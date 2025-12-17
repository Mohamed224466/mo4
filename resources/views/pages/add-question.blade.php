@extends('layouts.app')

@section('title', 'إضافة أسئلة جديدة - مسابقة النبوي')

@section('styles')
<style>
    .add-question-body {
        background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
        color: white;
        min-height: 100vh;
        font-family: 'Segoe UI', sans-serif;
        padding: 20px;
    }
    
    .header {
        text-align: center;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 2px solid rgba(255, 255, 255, 0.1);
    }
    
    .header-icon {
        font-size: 3em;
        color: #3B82F6;
        margin-bottom: 15px;
    }
    
    .header h1 {
        font-size: 2em;
        margin-bottom: 10px;
        color: #F8FAFC;
    }
    
    .header p {
        color: #94A3B8;
    }
    
    .form-container {
        max-width: 800px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.07);
        border-radius: 20px;
        padding: 30px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }
    
    .form-group {
        margin-bottom: 25px;
    }
    
    .form-label {
        display: block;
        margin-bottom: 10px;
        font-weight: 500;
        color: #F8FAFC;
        font-size: 1.1em;
    }
    
    .form-input, .form-textarea, .form-select {
        width: 100%;
        padding: 15px;
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        color: white;
        font-size: 1em;
        font-family: 'Segoe UI', sans-serif;
        transition: all 0.3s;
    }
    
    .form-input:focus, .form-textarea:focus, .form-select:focus {
        outline: none;
        border-color: #3B82F6;
        background: rgba(255, 255, 255, 0.15);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .form-textarea {
        min-height: 120px;
        resize: vertical;
    }
    
    .question-type-selector {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .type-btn {
        flex: 1;
        padding: 15px;
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        color: white;
        cursor: pointer;
        text-align: center;
        transition: all 0.3s;
        font-size: 1em;
    }
    
    .type-btn.active {
        background: rgba(59, 130, 246, 0.3);
        border-color: #3B82F6;
        color: #60A5FA;
    }
    
    .options-container {
        margin-top: 20px;
    }
    
    .option-item {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 15px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .option-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    
    .option-letter {
        width: 40px;
        height: 40px;
        background: rgba(59, 130, 246, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: #60A5FA;
    }
    
    .correct-checkbox {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }
    
    .correct-checkbox input {
        width: 20px;
        height: 20px;
    }
    
    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
        flex-wrap: wrap;
    }
    
    .submit-btn {
        flex: 1;
        padding: 18px;
        background: linear-gradient(135deg, #10B981, #34D399);
        border: none;
        border-radius: 10px;
        color: white;
        font-size: 1.1em;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s;
        min-width: 200px;
    }
    
    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
    }
    
    .reset-btn {
        flex: 1;
        padding: 18px;
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        color: white;
        font-size: 1.1em;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s;
        min-width: 200px;
    }
    
    .reset-btn:hover {
        background: rgba(255, 255, 255, 0.2);
    }
    
    .back-btn {
        display: inline-block;
        margin-top: 20px;
        padding: 12px 25px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 8px;
        color: white;
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .back-btn:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }
    
    .footer {
        text-align: center;
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        color: #94A3B8;
        font-size: 0.9em;
    }
    
    .footer .signature {
        color: #60A5FA;
        font-weight: bold;
        margin-top: 5px;
    }
    
    @media (max-width: 768px) {
        .form-container {
            padding: 20px;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .submit-btn, .reset-btn {
            min-width: 100%;
        }
    }
</style>
@endsection

@section('body-class', 'add-question-body')

@section('content')
<div class="header">
    <div class="header-icon">📝</div>
    <h1>إضافة سؤال جديد</h1>
    <p>أضف أسئلة مسابقة النبوي في اللغة العربية هنا</p>
</div>

<div class="form-container">
    <form id="questionForm">
        @csrf
        
        <div class="form-group">
            <label class="form-label">نص السؤال *</label>
            <textarea class="form-textarea" id="questionText" placeholder="اكتب نص السؤال هنا..." required></textarea>
        </div>
        
        <div class="form-group">
            <label class="form-label">نوع السؤال</label>
            <div class="question-type-selector">
                <button type="button" class="type-btn active" data-type="direct">سؤال مباشر</button>
                <button type="button" class="type-btn" data-type="with_text">سؤال مع نص/شعر</button>
            </div>
        </div>
        
        <div class="form-group" id="textContentGroup" style="display: none;">
            <label class="form-label">النص أو الشعر</label>
            <textarea class="form-textarea" id="textContent" placeholder="اكتب النص أو الشعر هنا..."></textarea>
        </div>
        
        <div class="form-group">
            <label class="form-label">عدد النقاط</label>
            <input type="number" class="form-input" id="points" value="10" min="1" max="100">
        </div>
        
        <div class="options-container">
            <label class="form-label">خيارات الإجابة *</label>
            
            <div class="option-item">
                <div class="option-header">
                    <div class="option-letter">أ</div>
                    <label class="correct-checkbox">
                        <input type="radio" name="correct_answer" value="a" checked>
                        <span>الإجابة الصحيحة</span>
                    </label>
                </div>
                <input type="text" class="form-input option-input" data-key="a" placeholder="النص الخاص بالخيار أ..." required>
            </div>
            
            <div class="option-item">
                <div class="option-header">
                    <div class="option-letter">ب</div>
                    <label class="correct-checkbox">
                        <input type="radio" name="correct_answer" value="b">
                        <span>الإجابة الصحيحة</span>
                    </label>
                </div>
                <input type="text" class="form-input option-input" data-key="b" placeholder="النص الخاص بالخيار ب..." required>
            </div>
            
            <div class="option-item">
                <div class="option-header">
                    <div class="option-letter">ج</div>
                    <label class="correct-checkbox">
                        <input type="radio" name="correct_answer" value="c">
                        <span>الإجابة الصحيحة</span>
                    </label>
                </div>
                <input type="text" class="form-input option-input" data-key="c" placeholder="النص الخاص بالخيار ج..." required>
            </div>
            
            <div class="option-item">
                <div class="option-header">
                    <div class="option-letter">د</div>
                    <label class="correct-checkbox">
                        <input type="radio" name="correct_answer" value="d">
                        <span>الإجابة الصحيحة</span>
                    </label>
                </div>
                <input type="text" class="form-input option-input" data-key="d" placeholder="النص الخاص بالخيار د..." required>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="submit-btn">
                <span>💾</span> حفظ السؤال
            </button>
            <button type="button" class="reset-btn" onclick="resetForm()">
                <span>🗑️</span> مسح النموذج
            </button>
        </div>
    </form>
    
    <div style="text-align: center; margin-top: 30px;">
        <a href="{{ route('teacher') }}" class="back-btn">
            ← العودة إلى لوحة التحكم
        </a>
    </div>
</div>

<div class="footer">
    <p>نظام مسابقة النبوي في اللغة العربية</p>
    <p class="signature">صمم ونفذ بواسطة: محمد إبراهيم</p>
    <p style="margin-top: 5px; font-size: 0.8em; color: #64748b;">جميع الحقوق محفوظة © 2025 - 2026</p>
</div>
@endsection

@section('scripts')
<script>
    // تغيير نوع السؤال
    document.querySelectorAll('.type-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.type-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const type = this.dataset.type;
            const textContentGroup = document.getElementById('textContentGroup');
            
            if (type === 'with_text') {
                textContentGroup.style.display = 'block';
            } else {
                textContentGroup.style.display = 'none';
            }
        });
    });
    
    // إرسال النموذج
    document.getElementById('questionForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const questionText = document.getElementById('questionText').value.trim();
        const questionType = document.querySelector('.type-btn.active').dataset.type;
        const textContent = document.getElementById('textContent').value.trim();
        const points = parseInt(document.getElementById('points').value);
        const correctAnswer = document.querySelector('input[name="correct_answer"]:checked').value;
        
        // جمع الخيارات
        const options = {};
        document.querySelectorAll('.option-input').forEach(input => {
            options[input.dataset.key] = input.value.trim();
        });
        
        // التحقق من البيانات
        if (!questionText) {
            alert('الرجاء إدخال نص السؤال');
            return;
        }
        
        for (let key in options) {
            if (!options[key]) {
                alert(`الرجاء إدخال نص للخيار ${key.toUpperCase()}`);
                return;
            }
        }
        
        try {
            const response = await fetch('/api/questions', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    question_text: questionText,
                    question_type: questionType,
                    text_content: questionType === 'with_text' ? textContent : null,
                    points: points,
                    options: options,
                    correct_answer: correctAnswer
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert('✅ تم حفظ السؤال بنجاح!');
                resetForm();
            } else {
                alert('❌ حدث خطأ في حفظ السؤال');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('❌ حدث خطأ في الاتصال بالخادم');
        }
    });
    
    // مسح النموذج
    function resetForm() {
        document.getElementById('questionForm').reset();
        document.getElementById('textContentGroup').style.display = 'none';
        document.querySelector('.type-btn[data-type="direct"]').classList.add('active');
        document.querySelector('.type-btn[data-type="with_text"]').classList.remove('active');
        document.querySelector('input[name="correct_answer"][value="a"]').checked = true;
    }
</script>
@endsection