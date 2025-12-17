<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\LiveController;

// الصفحات
Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/teacher', [PageController::class, 'teacher'])->name('teacher');
Route::get('/add-question', [PageController::class, 'addQuestion'])->name('add-question');
Route::get('/boys', [PageController::class, 'boys'])->name('boys');
Route::get('/girls', [PageController::class, 'girls'])->name('girls');
Route::get('/tv', [PageController::class, 'tv'])->name('tv');

// أحداث المزامنة
Route::get('/live/updates', [LiveController::class, 'streamUpdates']);
Route::post('/live/show-question/{id}', [LiveController::class, 'showQuestion']);
Route::post('/live/open-answers', [LiveController::class, 'openAnswers']);
Route::post('/live/show-results', [LiveController::class, 'showResults']);
Route::post('/live/next-question', [LiveController::class, 'nextQuestion']);
Route::post('/live/submit-answer', [LiveController::class, 'submitAnswer']);

// APIs
Route::post('/api/questions', function(\Illuminate\Http\Request $request) {
    $request->validate([
        'question_text' => 'required',
        'question_type' => 'required|in:direct,with_text',
        'points' => 'required|integer|min:1',
        'options' => 'required|array',
        'correct_answer' => 'required|in:a,b,c,d'
    ]);
    
    // إنشاء السؤال
    $question = \App\Models\Question::create([
        'question_text' => $request->question_text,
        'question_type' => $request->question_type,
        'text_content' => $request->text_content,
        'points' => $request->points
    ]);
    
    // إنشاء الخيارات
    foreach ($request->options as $key => $text) {
        \App\Models\QuestionOption::create([
            'question_id' => $question->id,
            'option_key' => $key,
            'option_text' => $text,
            'is_correct' => $key === $request->correct_answer
        ]);
    }
    
    return response()->json(['success' => true, 'question_id' => $question->id]);
});

Route::get('/api/status', function() {
    $status = \App\Models\LiveStatus::first();
    if (!$status) {
        $status = new \App\Models\LiveStatus();
    }
    
    return response()->json($status);
});

Route::get('/api/teams', function() {
    return \App\Models\Team::all();
});