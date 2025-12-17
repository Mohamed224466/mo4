@extends('layouts.app')

@section('title', 'شاشة العرض - مسابقة اللغة العربية')

@section('styles')
<style>
    .tv-body {
        background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
        color: white;
        min-height: 100vh;
        font-family: 'Segoe UI', sans-serif;
        padding: 20px;
        overflow-x: hidden;
    }
    
    /* Header */
    .tv-header {
        text-align: center;
        padding: 20px 0;
        border-bottom: 3px solid rgba(255, 255, 255, 0.2);
        margin-bottom: 30px;
        position: relative;
    }
    
    .tv-header::after {
        content: '';
        position: absolute;
        bottom: -3px;
        left: 25%;
        right: 25%;
        height: 3px;
        background: linear-gradient(90deg, transparent, #3B82F6, transparent);
    }
    
    .tv-title {
        font-size: 2.8em;
        margin-bottom: 10px;
        color: #F8FAFC;
        text-shadow: 0 0 20px rgba(96, 165, 250, 0.5);
        letter-spacing: 1px;
    }
    
    .tv-subtitle {
        font-size: 1.3em;
        color: #94A3B8;
        margin-bottom: 15px;
    }
    
    /* Scores Board */
    .scores-board {
        display: flex;
        justify-content: center;
        gap: 50px;
        margin-bottom: 40px;
        flex-wrap: wrap;
    }
    
    .team-score-card {
        min-width: 300px;
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        position: relative;
        overflow: hidden;
        transition: transform 0.5s;
    }
    
    .team-score-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
        animation: shine 3s infinite;
    }
    
    @keyframes shine {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }
    
    .team-score-card.boys {
        background: linear-gradient(135deg, #1E3A8A, #3B82F6);
        box-shadow: 0 15px 30px rgba(30, 58, 138, 0.4);
    }
    
    .team-score-card.girls {
        background: linear-gradient(135deg, #7C3AED, #A855F7);
        box-shadow: 0 15px 30px rgba(124, 58, 237, 0.4);
    }
    
    .team-icon {
        font-size: 3em;
        margin-bottom: 15px;
        filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.3));
    }
    
    .team-name {
        font-size: 1.8em;
        margin-bottom: 15px;
        font-weight: bold;
    }
    
    .team-score {
        font-size: 4em;
        font-weight: bold;
        color: white;
        text-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    
    .score-star {
        color: #FBBF24;
        margin-right: 10px;
        font-size: 0.8em;
    }
    
    /* Question Container */
    .question-container {
        max-width: 1000px;
        margin: 0 auto 40px;
        background: rgba(255, 255, 255, 0.07);
        border-radius: 25px;
        padding: 40px;
        border: 2px solid rgba(255, 255, 255, 0.15);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .question-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #10B981, #3B82F6, #8B5CF6);
    }
    
    .question-header {
        text-align: center;
        margin-bottom: 30px;
        position: relative;
    }
    
    .question-label {
        display: inline-block;
        background: rgba(59, 130, 246, 0.2);
        padding: 10px 30px;
        border-radius: 50px;
        font-size: 1.1em;
        color: #60A5FA;
        border: 2px solid rgba(96, 165, 250, 0.3);
        margin-bottom: 20px;
    }
    
    .text-content-display {
        background: rgba(0, 0, 0, 0.3);
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 30px;
        border-right: 5px solid #10B981;
        font-size: 1.3em;
        line-height: 1.8;
        max-height: 300px;
        overflow-y: auto;
        text-align: center;
        font-style: italic;
    }
    
    .question-text {
        font-size: 2em;
        text-align: center;
        margin-bottom: 40px;
        color: #F8FAFC;
        line-height: 1.5;
        padding: 0 20px;
    }
    
    /* Options Grid */
    .tv-options-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .tv-option {
        background: rgba(255, 255, 255, 0.1);
        border: 3px solid rgba(255, 255, 255, 0.2);
        border-radius: 15px;
        padding: 25px;
        text-align: center;
        font-size: 1.4em;
        color: white;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        min-height: 100px;
    }
    
    .tv-option.correct {
        background: rgba(16, 185, 129, 0.3);
        border-color: #10B981;
        box-shadow: 0 0 30px rgba(16, 185, 129, 0.4);
        transform: scale(1.02);
    }
    
    .tv-option.incorrect {
        background: rgba(239, 68, 68, 0.3);
        border-color: #EF4444;
        opacity: 0.7;
    }
    
    .option-letter {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5em;
        font-weight: bold;
    }
    
    .option-text {
        flex-grow: 1;
        text-align: right;
    }
    
    /* Status Messages */
    .status-container {
        text-align: center;
        margin: 30px 0;
        padding: 25px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 15px;
        border: 2px solid rgba(255, 255, 255, 0.1);
    }
    
    .status-message {
        font-size: 1.8em;
        color: #FBBF24;
        animation: pulse 2s infinite;
        margin-bottom: 15px;
    }
    
    .timer-display {
        font-size: 5em;
        font-weight: bold;
        color: #EF4444;
        text-shadow: 0 0 20px rgba(239, 68, 68, 0.5);
        margin: 20px 0;
        font-family: monospace;
    }
    
    /* Footer */
    .tv-footer {
        text-align: center;
        padding: 25px;
        margin-top: 40px;
        border-top: 2px solid rgba(255, 255, 255, 0.1);
        color: #94A3B8;
        font-size: 0.9em;
    }
    
    .tv-footer .developer {
        color: #60A5FA;
        font-weight: bold;
        font-size: 1.1em;
        margin-top: 10px;
    }
    
    /* Animations */
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
    
    @keyframes slideIn {
        from { transform: translateY(50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    
    .slide-in {
        animation: slideIn 0.8s ease-out;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .tv-title {
            font-size: 2em;
        }
        
        .team-score-card {
            min-width: 100%;
            margin-bottom: 20px;
        }
        
        .team-score {
            font-size: 3em;
        }
        
        .question-container {
            padding: 20px;
        }
        
        .question-text {
            font-size: 1.5em;
        }
        
        .tv-options-grid {
            grid-template-columns: 1fr;
        }
        
        .tv-option {
            min-height: 80px;
            padding: 20px;
            font-size: 1.2em;
        }
        
        .timer-display {
            font-size: 3em;
        }
    }
</style>
@endsection

@section('body-class', 'tv-body')

@section('content')
<div class="tv-header">
    <h1 class="tv-title">📺 مسابقة النبوي في اللغة العربية</h1>
    <p class="tv-subtitle">منافسة علمية بين فريق الأولاد وفريق البنات</p>
</div>

<div class="scores-board">
    <div class="team-score-card boys slide-in">
        <div class="team-icon">👦</div>
        <div class="team-name">فريق الأولاد</div>
        <div class="team-score">
            <span class="score-star">⭐</span>
            <span id="boysScoreValue">0</span>
        </div>
    </div>
    
    <div class="team-score-card girls slide-in">
        <div class="team-icon">👧</div>
        <div class="team-name">فريق البنات</div>
        <div class="team-score">
            <span class="score-star">⭐</span>
            <span id="girlsScoreValue">0</span>
        </div>
    </div>
</div>

<div class="question-container slide-in" id="questionContainer" style="display: none;">
    <div class="question-header">
        <div class="question-label">السؤال الحالي</div>
    </div>
    
    <div id="textContentDisplay" class="text-content-display" style="display: none;"></div>
    <div id="questionTextDisplay" class="question-text"></div>
    
    <div class="tv-options-grid" id="optionsDisplay">
        <!-- الخيارات تظهر هنا -->
    </div>
</div>

<div class="status-container">
    <div id="statusMessage" class="status-message">⏳ في انتظار بدء المسابقة...</div>
    <div id="timerDisplay" class="timer-display" style="display: none;">30</div>
</div>

<div class="tv-footer">
    <p>نظام المسابقة التعليمية التفاعلية - مسابقة النبوي في اللغة العربية</p>
    <p class="developer">صمم ونفذ بواسطة: محمد إبراهيم</p>
    <p style="font-size: 0.8em; margin-top: 10px; opacity: 0.7;">جميع الحقوق محفوظة © 2025 - 2026</p>
</div>
@endsection

@section('scripts')
<script>
    let currentQuestion = null;
    let timer = 30;
    let timerInterval = null;
    
    // اتصال مباشر
    const eventSource = new EventSource('/live/updates');
    
    eventSource.onmessage = function(event) {
        try {
            const data = JSON.parse(event.data);
            updateTV(data);
        } catch (error) {
            console.error('Error parsing update:', error);
        }
    };
    
    eventSource.onerror = function(error) {
        console.error('EventSource error:', error);
        document.getElementById('statusMessage').textContent = '⚠️ جارِ إعادة الاتصال...';
    };
    
    function updateTV(data) {
        // تحديث النقاط
        if (data.teams) {
            data.teams.forEach(team => {
                if (team.name === 'boys') {
                    document.getElementById('boysScoreValue').textContent = team.total_score;
                } else if (team.name === 'girls') {
                    document.getElementById('girlsScoreValue').textContent = team.total_score;
                }
            });
        }
        
        // تحديث الحالة والسؤال
        if (data.status) {
            updateStatus(data.status, data.questions);
        }
    }
    
    function updateStatus(status, questions) {
        const questionContainer = document.getElementById('questionContainer');
        const statusMessage = document.getElementById('statusMessage');
        const timerDisplay = document.getElementById('timerDisplay');
        
        if (!status.current_question_id) {
            // لا يوجد سؤال معروض
            statusMessage.textContent = '⏳ في انتظار بدء المسابقة...';
            timerDisplay.style.display = 'none';
            questionContainer.style.display = 'none';
            stopTimer();
            return;
        }
        
        // عرض السؤال
        questionContainer.style.display = 'block';
        
        if (!status.is_accepting_answers && !status.show_results) {
            // السؤال معروض ولكن الإجابة مقفولة
            statusMessage.textContent = '🔒 السؤال معروض... انتظر فتح الإجابة';
            timerDisplay.style.display = 'none';
            loadQuestion(status.current_question_id, questions);
            stopTimer();
        }
        else if (status.is_accepting_answers && !status.show_results) {
            // الإجابة مفتوحة
            statusMessage.textContent = '⚡ وقت الإجابة!';
            timerDisplay.style.display = 'block';
            startTimer();
        }
        else if (status.show_results) {
            // عرض النتائج
            statusMessage.textContent = '🎯 النتائج النهائية!';
            timerDisplay.style.display = 'none';
            stopTimer();
            showResults(questions);
        }
    }
    
    function loadQuestion(questionId, questions) {
        if (!questions) return;
        
        // البحث عن السؤال الحالي
        currentQuestion = questions.find(q => q.id == questionId);
        if (!currentQuestion) return;
        
        // عرض النص إذا كان موجوداً
        const textContentDisplay = document.getElementById('textContentDisplay');
        if (currentQuestion.text_content) {
            textContentDisplay.textContent = currentQuestion.text_content;
            textContentDisplay.style.display = 'block';
        } else {
            textContentDisplay.style.display = 'none';
        }
        
        // عرض نص السؤال
        document.getElementById('questionTextDisplay').textContent = currentQuestion.question_text;
        
        // عرض الخيارات
        const optionsDisplay = document.getElementById('optionsDisplay');
        optionsDisplay.innerHTML = '';
        
        if (currentQuestion.options) {
            currentQuestion.options.forEach(option => {
                const optionDiv = document.createElement('div');
                optionDiv.className = 'tv-option';
                optionDiv.dataset.key = option.option_key;
                
                optionDiv.innerHTML = `
                    <div class="option-letter">${option.option_key.toUpperCase()}</div>
                    <div class="option-text">${option.option_text}</div>
                `;
                
                optionsDisplay.appendChild(optionDiv);
            });
        }
        
        // إزالة ألوان النتائج
        document.querySelectorAll('.tv-option').forEach(opt => {
            opt.classList.remove('correct', 'incorrect');
        });
    }
    
    function startTimer() {
        timer = 30;
        updateTimerDisplay();
        
        if (timerInterval) clearInterval(timerInterval);
        
        timerInterval = setInterval(() => {
            timer--;
            updateTimerDisplay();
            
            if (timer <= 0) {
                stopTimer();
            }
        }, 1000);
    }
    
    function stopTimer() {
        if (timerInterval) {
            clearInterval(timerInterval);
            timerInterval = null;
        }
    }
    
    function updateTimerDisplay() {
        const timerDisplay = document.getElementById('timerDisplay');
        timerDisplay.textContent = timer;
        
        // تغيير اللون عندما يقل الوقت
        if (timer <= 10) {
            timerDisplay.style.color = '#EF4444';
            timerDisplay.style.animation = 'pulse 0.5s infinite';
        } else if (timer <= 20) {
            timerDisplay.style.color = '#F59E0B';
            timerDisplay.style.animation = 'none';
        } else {
            timerDisplay.style.color = '#10B981';
            timerDisplay.style.animation = 'none';
        }
    }
    
    function showResults(questions) {
        if (!currentQuestion || !questions) return;
        
        // إيجاد الإجابة الصحيحة
        const correctOption = currentQuestion.options?.find(opt => opt.is_correct);
        if (!correctOption) return;
        
        // تلوين الإجابات
        document.querySelectorAll('.tv-option').forEach(opt => {
            if (opt.dataset.key === correctOption.option_key) {
                opt.classList.add('correct');
            } else {
                opt.classList.add('incorrect');
            }
        });
    }
    
    // إغلاق الاتصال عند إغلاق الصفحة
    window.addEventListener('beforeunload', () => {
        eventSource.close();
        stopTimer();
    });
</script>
@endsection