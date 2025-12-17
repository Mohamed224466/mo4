<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\LiveStatus;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. إنشاء الفرق
        Team::create([
            'name' => 'boys',
            'color_code' => '#1E3A8A',
            'total_score' => 0
        ]);
        
        Team::create([
            'name' => 'girls',
            'color_code' => '#7C3AED',
            'total_score' => 0
        ]);
        
        // 2. إنشاء حالة المسابقة
        LiveStatus::create([
            'current_question_id' => null,
            'is_accepting_answers' => false,
            'show_results' => false
        ]);
        
        // 3. إضافة أسئلة تجريبية
        $question1 = Question::create([
            'question_text' => 'ما إعراب كلمة "الطلاب" في الجملة: "اجتهد الطلاب"؟',
            'question_type' => 'direct',
            'points' => 10
        ]);
        
        $question1->options()->createMany([
            ['option_key' => 'a', 'option_text' => 'فاعل مرفوع', 'is_correct' => true],
            ['option_key' => 'b', 'option_text' => 'مفعول به منصوب', 'is_correct' => false],
            ['option_key' => 'c', 'option_text' => 'مبتدأ مرفوع', 'is_correct' => false],
            ['option_key' => 'd', 'option_text' => 'خبر مرفوع', 'is_correct' => false],
        ]);
        
        $question2 = Question::create([
            'question_text' => 'صحح الخطأ الإملائي في الجملة: "ذهبتُ إلي المدرسه"',
            'question_type' => 'direct',
            'points' => 15
        ]);
        
        $question2->options()->createMany([
            ['option_key' => 'a', 'option_text' => 'إلى المدرسة', 'is_correct' => true],
            ['option_key' => 'b', 'option_text' => 'إلي المدرسه', 'is_correct' => false],
            ['option_key' => 'c', 'option_text' => 'إلى المدرسه', 'is_correct' => false],
            ['option_key' => 'd', 'option_text' => 'إلي المدرسة', 'is_correct' => false],
        ]);
        
        // سؤال مع نص
        $question3 = Question::create([
            'question_text' => 'ما المعنى العام للبيت الشعري؟',
            'question_type' => 'with_text',
            'text_content' => 'إذا المرء لا يرعاك إلا تكلفاً فدعه ولا تكثر عليه التأسفا',
            'points' => 20
        ]);
        
        $question3->options()->createMany([
            ['option_key' => 'a', 'option_text' => 'الحث على الصبر', 'is_correct' => false],
            ['option_key' => 'b', 'option_text' => 'ذم النفاق والمنافقين', 'is_correct' => true],
            ['option_key' => 'c', 'option_text' => 'مدح الصداقة', 'is_correct' => false],
            ['option_key' => 'd', 'option_text' => 'الدعوة إلى التسامح', 'is_correct' => false],
        ]);
    }
}