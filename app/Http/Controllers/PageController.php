<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Team;
use App\Models\LiveStatus;
use App\Models\Question;
use App\Models\QuestionOption;

class PageController extends Controller
{
    // الصفحة الرئيسية
    public function index()
    {
        return view('pages.index');
    }
    
    // صفحة الأستاذ
    public function teacher()
    {
        $this->createTeamsIfNotExist();
        $this->createLiveStatusIfNotExist();
        
        $questions = Question::with('options')->get();
        $teams = Team::all();
        $currentStatus = LiveStatus::first();
        
        return view('pages.teacher', compact('questions', 'teams', 'currentStatus'));
    }
    
    // صفحة إضافة الأسئلة
    public function addQuestion()
    {
        return view('pages.add-question');
    }
    
    // صفحة فريق الأولاد
    public function boys()
    {
        $this->createTeamsIfNotExist();
        $this->createLiveStatusIfNotExist();
        
        $team = Team::where('name', 'boys')->first();
        $currentStatus = LiveStatus::first();
        $currentQuestion = null;
        
        if ($currentStatus && $currentStatus->current_question_id) {
            $currentQuestion = Question::with('options')->find($currentStatus->current_question_id);
        }
        
        return view('pages.boys', compact('team', 'currentStatus', 'currentQuestion'));
    }
    
    // صفحة فريق البنات
    public function girls()
    {
        $this->createTeamsIfNotExist();
        $this->createLiveStatusIfNotExist();
        
        $team = Team::where('name', 'girls')->first();
        $currentStatus = LiveStatus::first();
        $currentQuestion = null;
        
        if ($currentStatus && $currentStatus->current_question_id) {
            $currentQuestion = Question::with('options')->find($currentStatus->current_question_id);
        }
        
        return view('pages.girls', compact('team', 'currentStatus', 'currentQuestion'));
    }
    
    // شاشة العرض
    public function tv()
    {
        $this->createTeamsIfNotExist();
        $this->createLiveStatusIfNotExist();
        
        $currentStatus = LiveStatus::first();
        $teams = Team::all();
        $questions = Question::with('options')->get();
        
        return view('pages.tv', compact('currentStatus', 'teams', 'questions'));
    }
    
    // دالة مساعدة: إنشاء الفرق إذا لم تكن موجودة
    private function createTeamsIfNotExist()
    {
        if (!Schema::hasTable('teams')) {
            return;
        }
        
        if (!Team::where('name', 'boys')->exists()) {
            Team::create([
                'name' => 'boys',
                'color_code' => '#1E3A8A',
                'total_score' => 0
            ]);
        }
        
        if (!Team::where('name', 'girls')->exists()) {
            Team::create([
                'name' => 'girls',
                'color_code' => '#7C3AED',
                'total_score' => 0
            ]);
        }
    }
    
    // دالة مساعدة: إنشاء حالة المسابقة إذا لم تكن موجودة
    private function createLiveStatusIfNotExist()
    {
        if (!Schema::hasTable('live_statuses')) {
            return;
        }
        
        if (!LiveStatus::exists()) {
            LiveStatus::create([
                'current_question_id' => null,
                'is_accepting_answers' => false,
                'show_results' => false
            ]);
        }
    }
}