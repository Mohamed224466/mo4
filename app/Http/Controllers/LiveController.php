<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LiveStatus;
use App\Models\Question;
use App\Models\Team;
use App\Models\Answer;

class LiveController extends Controller
{
    // تيار التحديثات (Server-Sent Events)
  public function streamUpdates()
{
    header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache');
    header('X-Accel-Buffering: no');
    
    echo ":" . str_repeat(" ", 2048) . "\n";
    echo "retry: 3000\n\n";
    
    ob_flush();
    flush();
    
    while (true) {
        try {
            // الحصول على أحدث البيانات في كل مرة
            $status = LiveStatus::first();
            if (!$status) {
                $status = LiveStatus::create([
                    'current_question_id' => null,
                    'is_accepting_answers' => false,
                    'show_results' => false
                ]);
            }
            
            $teams = Team::all();
            $questions = Question::with('options')->get();
            
            // تحويل البيانات بشكل آمن
            $data = [
                'status' => [
                    'id' => $status->id,
                    'current_question_id' => $status->current_question_id,
                    'is_accepting_answers' => (bool)$status->is_accepting_answers,
                    'show_results' => (bool)$status->show_results,
                    'created_at' => $status->created_at?->toDateTimeString(),
                    'updated_at' => $status->updated_at?->toDateTimeString()
                ],
                'teams' => $teams->map(function($team) {
                    return [
                        'id' => $team->id,
                        'name' => $team->name,
                        'color_code' => $team->color_code,
                        'total_score' => $team->total_score
                    ];
                })->values()->toArray(), // استخدم values() لضمان المصفوفة
                'questions' => $questions->map(function($question) {
                    return [
                        'id' => $question->id,
                        'question_text' => $question->question_text ?? '',
                        'question_type' => $question->question_type ?? 'direct',
                        'text_content' => $question->text_content,
                        'points' => $question->points ?? 10,
                        'options' => $question->options->map(function($option) {
                            return [
                                'id' => $option->id,
                                'option_key' => $option->option_key ?? 'a',
                                'option_text' => $option->option_text ?? '',
                                'is_correct' => (bool)($option->is_correct ?? false)
                            ];
                        })->values()->toArray()
                    ];
                })->values()->toArray(),
                'timestamp' => now()->toDateTimeString(),
                'server_time' => time()
            ];
            
            // إرسال البيانات
            echo "data: " . json_encode($data) . "\n\n";
            
            ob_flush();
            flush();
            
            sleep(1);
            
        } catch (\Exception $e) {
            error_log('SSE Error: ' . $e->getMessage());
            echo "data: " . json_encode(['error' => $e->getMessage(), 'timestamp' => now()]) . "\n\n";
            ob_flush();
            flush();
            sleep(2);
        }
    }
}
    
    // عرض سؤال
    public function showQuestion($id)
    {
        try {
            $status = LiveStatus::first();
            if (!$status) {
                $status = new LiveStatus();
            }
            
            $status->current_question_id = $id;
            $status->is_accepting_answers = false;
            $status->show_results = false;
            $status->save();
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    // فتح الإجابة
    public function openAnswers()
    {
        try {
            $status = LiveStatus::first();
            if (!$status) {
                $status = new LiveStatus();
            }
            
            $status->is_accepting_answers = true;
            $status->save();
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    // عرض النتائج
    public function showResults()
    {
        try {
            $status = LiveStatus::first();
            if (!$status) {
                $status = new LiveStatus();
            }
            
            $status->show_results = true;
            $status->save();
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    // السؤال التالي
    public function nextQuestion()
    {
        try {
            $status = LiveStatus::first();
            if (!$status) {
                $status = new LiveStatus();
            }
            
            $status->current_question_id = null;
            $status->is_accepting_answers = false;
            $status->show_results = false;
            $status->save();
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    // تسليم إجابة
    public function submitAnswer(Request $request)
    {
        try {
            $request->validate([
                'team_id' => 'required|exists:teams,id',
                'question_id' => 'required|exists:questions,id',
                'selected_option' => 'required|in:a,b,c,d'
            ]);
            
            // احسب إذا كانت الإجابة صحيحة
            $question = Question::find($request->question_id);
            $correctOption = $question->options()->where('is_correct', true)->first();
            
            $isCorrect = $correctOption && $correctOption->option_key == $request->selected_option;
            
            // احفظ الإجابة
            $answer = Answer::create([
                'team_id' => $request->team_id,
                'question_id' => $request->question_id,
                'selected_option' => $request->selected_option,
                'is_correct' => $isCorrect
            ]);
            
            // حدث النقاط لو كانت الإجابة صحيحة
            if ($isCorrect) {
                $team = Team::find($request->team_id);
                $team->total_score += $question->points ?? 10;
                $team->save();
            }
            
            return response()->json([
                'success' => true,
                'is_correct' => $isCorrect,
                'correct_answer' => $correctOption ? $correctOption->option_key : null
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
