@extends('layouts.app')

@section('title', 'فريق البنات')

@section('styles')
<style>
    .girls-body {
        background: linear-gradient(135deg, #7C3AED 0%, #A855F7 100%);
        color: white;
        min-height: 100vh;
        font-family: 'Segoe UI', sans-serif;
        display: flex;
        flex-direction: column;
    }
    
    /* Header */
    .team-header {
        text-align: center;
        padding: 30px 20px;
        background: rgba(0, 0, 0, 0.2);
        border-bottom: 2px solid rgba(255, 255, 255, 0.1);
    }
    
    .team-icon {
        font-size: 3.5em;
        margin-bottom: 15px;
        filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.3));
    }
    
    .team-title {
        font-size: 2.2em;
        margin-bottom: 10px;
        color: #F8FAFC;
    }
    
    .team-subtitle {
        color: rgba(255, 255, 255, 0.8);
        font-size: 1.1em;
    }
    
    /* Scores Container */
    .scores-container {
        display: flex;
        justify-content: center;
        gap: 40px;
        margin: 30px 0;
        flex-wrap: wrap;
    }
    
    .score-card {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 15px;
        padding: 25px;
        min-width: 200px;
        text-align: center;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: transform 0.3s;
    }
    
    .score-card:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.2);
    }
    
    .score-card.girls {
        box-shadow: 0 10px 20px rgba(124, 58, 237, 0.4);
    }
    
    .score-card.boys {
        background: rgba(30, 58, 138, 0.15);
        border-color: rgba(59, 130, 246, 0.3);
        box-shadow: 0 10px 20px rgba(30, 58, 138, 0.4);
    }
    
    .score-label {
        font-size: 1em;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .score-value {
        font-size: 2.8em;
        font-weight: bold;
        color: white;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }
    
    .score-star {
        color: #FBBF24;
        margin-right: 5px;
    }
    
    /* Question Container */
    .question-container {
        flex-grow: 1;
        padding: 20px;
        max-width: 800px;
        margin: 0 auto;
        width: 100%;
    }
    
    .question-box {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        border: 2px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }
    
    .question-text {
        font-size: 1.4em;
        line-height: 1.6;
        margin-bottom: 25px;
        color: #F8FAFC;
        text-align: center;
    }
    
    .text-content {
        background: rgba(0, 0, 0, 0.2);
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 25px;
        border-right: 4px solid #A855F7;
        font-size: 1.1em;
        line-height: 1.8;
        max-height: 200px;
        overflow-y: auto;
    }
    
    /* Options */
    .options-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }
    
    .option-btn {
        padding: 18px;
        background: rgba(255, 255, 255, 0.15);
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 12px;
        color: white;
        font-size: 1.1em;
        cursor: pointer;
        transition: all 0.3s;
        text-align: right;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .option-btn:hover:not(:disabled) {
        background: rgba(255, 255, 255, 0.25);
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    }
    
    .option-btn:disabled {
        cursor: not-allowed;
        opacity: 0.7;
    }
    
    .option-btn.selected {
        background: rgba(168, 85, 247, 0.4);
        border-color: #A855F7;
        box-shadow: 0 0 20px rgba(168, 85, 247, 0.3);
    }
    
    .option-btn.correct {
        background: rgba(16, 185, 129, 0.4);
        border-color: #10B981;
    }
    
    .option-btn.incorrect {
        background: rgba(239, 68, 68, 0.4);
        border-color: #EF4444;
    }
    
    .option-key {
        background: rgba(255, 255, 255, 0.2);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.2em;
    }
    
    /* Status Messages */
   /* في قسم الـ Status Messages غير الألوان */

.status-message {
    text-align: center;
    padding: 25px; /* زود المساحة */
    margin: 25px 0;
    background: linear-gradient(135deg, 
        rgba(255, 255, 255, 0.15) 0%, 
        rgba(255, 255, 255, 0.08) 100%
    );
    border-radius: 20px;
    font-size: 1.8em; /* زود حجم الخط */
    color: #FFFFFF; /* أبيض بدل الألوان الفاتحة */
    font-weight: bold; /* خط غامق */
    text-shadow: 
        0 2px 4px rgba(0, 0, 0, 0.5),
        0 0 20px rgba(255, 255, 255, 0.3); /* إضافة ظل للنص */
    border: 2px solid rgba(255, 255, 255, 0.3);
    box-shadow: 
        0 10px 30px rgba(0, 0, 0, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    animation: messagePulse 2s infinite;
}

@keyframes messagePulse {
    0%, 100% { 
        box-shadow: 
            0 10px 30px rgba(0, 0, 0, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
        transform: scale(1);
    }
    50% { 
        box-shadow: 
            0 15px 40px rgba(168, 85, 247, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.3);
        transform: scale(1.02);
    }
}

/* رسائل محددة */
.status-message.waiting {
    background: linear-gradient(135deg, 
        rgba(245, 158, 11, 0.3) 0%, 
        rgba(245, 158, 11, 0.15) 100%
    );
    border-color: rgba(245, 158, 11, 0.5);
    color: #FCD34D; /* أصفر فاتح */
}

.status-message.answering {
    background: linear-gradient(135deg, 
        rgba(168, 85, 247, 0.4) 0%, 
        rgba(168, 85, 247, 0.2) 100%
    );
    border-color: rgba(168, 85, 247, 0.6);
    color: #E9D5FF; /* بنفسجي فاتح */
}

.status-message.results {
    background: linear-gradient(135deg, 
        rgba(16, 185, 129, 0.4) 0%, 
        rgba(16, 185, 129, 0.2) 100%
    );
    border-color: rgba(16, 185, 129, 0.6);
    color: #A7F3D0; /* أخضر فاتح */
}
</style>
@endsection

@section('body-class', 'girls-body')

@section('content')
<div class="team-header">
    <div class="team-icon">👧</div>
    <h1 class="team-title">فريق البنات</h1>
    <p class="team-subtitle">جاهزات للمنافسة في مسابقة اللغة العربية</p>
</div>

<div class="scores-container">
    <div class="score-card girls">
        <div class="score-label">
            <span>👧</span>
            <span>نقاطنا</span>
        </div>
        <div class="score-value">
            <span class="score-star">⭐</span>
            <span id="girlsScoreValue">0</span>
        </div>
    </div>
    
    <div class="score-card boys">
        <div class="score-label">
            <span>👦</span>
            <span>نقاط الأولاد</span>
        </div>
        <div class="score-value">
            <span class="score-star">⭐</span>
            <span id="boysScoreValue">0</span>
        </div>
    </div>
</div>

<div class="question-container">
    <div id="statusMessage" class="status-message waiting">
        ⏳ في انتظار بدء المسابقة...
    </div>
    
    <div id="questionBox" class="question-box" style="display: none;">
        <div id="textContent" class="text-content" style="display: none;"></div>
        <div id="questionText" class="question-text"></div>
        
        <div class="options-grid" id="optionsContainer">
            <!-- الخيارات تظهر هنا -->
        </div>
        
        <div id="answerStatus" style="display: none; text-align: center; font-size: 1.2em; padding: 15px; border-radius: 10px; margin-top: 20px;"></div>
    </div>
</div>

<div class="team-footer">
    <p>💡 استعدين للإجابة - البنات دائماً متميزات!</p>
    <p style="font-size: 0.8em; margin-top: 10px; opacity: 0.6;">🔗 متصل بالنظام - التحديثات تلقائية</p>
</div>
@endsection

@section('scripts')
<script>
    let currentQuestion = null;
    let selectedOption = null;
    let teamId = 2; // فريق البنات (تأكد من ID الصحيح في قاعدة البيانات)
    let hasAnswered = false;
    // تنظيف الذاكرة
let dataCache = null;
let lastUpdateTime = 0;
const CACHE_DURATION = 1000; // ثانية واحدة

function shouldUpdate(data) {
    const now = Date.now();
    if (!dataCache || now - lastUpdateTime > CACHE_DURATION) {
        dataCache = data;
        lastUpdateTime = now;
        return true;
    }
    return false;
}

// وفي دالة updatePage
function updatePage(data) {
    if (!shouldUpdate(data)) {
        return; // لا تحدث إذا البيانات نفسها
    }
    
    // ... باقي الكود
}
    
    // اتصال مباشر
    const eventSource = new EventSource('/live/updates');
    
    eventSource.onmessage = function(event) {
        try {
            const data = JSON.parse(event.data);
            updatePage(data);
        } catch (error) {
            console.error('Error parsing update:', error);
        }
    };
    // أضف بعد eventSource.onmessage
eventSource.onmessage = function(event) {
    try {
        console.log('📡 Received data:', event.data); // دي علشان تشوف البيانات
        const data = JSON.parse(event.data);
        
        // طباعة تفصيلية للبيانات
        console.log('📊 Current Status:', data.status);
        console.log('❓ Current Question ID:', data.status?.current_question_id);
        console.log('🔓 Is Accepting Answers:', data.status?.is_accepting_answers);
        console.log('🎯 Show Results:', data.status?.show_results);
        console.log('📚 Questions Count:', data.questions?.length);
        
        updatePage(data);
    } catch (error) {
        console.error('Error parsing update:', error);
    }
};
    
    eventSource.onerror = function(error) {
        console.error('EventSource error:', error);
        document.getElementById('statusMessage').innerHTML = '⚠️ فقد الاتصال - جارِ إعادة المحاولة...';
    };
    
    function updatePage(data) {
        // تحديث النقاط
        if (data.teams) {
            data.teams.forEach(team => {
                if (team.name === 'girls') {
                    document.getElementById('girlsScoreValue').textContent = team.total_score;
                } else if (team.name === 'boys') {
                    document.getElementById('boysScoreValue').textContent = team.total_score;
                }
            });
        }
        
        // تحديث الحالة والسؤال
        if (data.status) {
            updateStatus(data.status, data.questions);
        }
    }
    
   function updateStatus(status, questions) {
    console.log('🔄 Updating status:', status);
    console.log('📋 Questions available:', questions?.length);
    
    const statusMessage = document.getElementById('statusMessage');
    const questionBox = document.getElementById('questionBox');
    const timerDisplay = document.getElementById('timerDisplay');
    
    // حالة 1: لا يوجد سؤال معروض
    if (!status || !status.current_question_id) {
        console.log('📭 No question displayed');
        statusMessage.innerHTML = '⏳ في انتظار عرض السؤال التالي...';
        statusMessage.className = 'status-message waiting';
        if (questionBox) questionBox.style.display = 'none';
        if (timerDisplay) timerDisplay.style.display = 'none';
        stopTimer();
        return;
    }
    
    console.log('✅ Question ID exists:', status.current_question_id);
    
    // حالة 2: السؤال معروض والإجابة مقفولة
    if (!status.is_accepting_answers && !status.show_results) {
        console.log('🔒 Question displayed, answers locked');
        statusMessage.innerHTML = '🔒 السؤال معروض - انتظر فتح الإجابة...';
        statusMessage.className = 'status-message waiting';
        if (timerDisplay) timerDisplay.style.display = 'none';
        
        // تأكد من تحميل السؤال
        if (questions && questions.length > 0) {
            loadQuestion(status.current_question_id, questions);
        } else {
            console.error('❌ No questions data available');
        }
        
        if (questionBox) questionBox.style.display = 'block';
        disableOptions();
        stopTimer();
    }
    // حالة 3: الإجابة مفتوحة
    else if (status.is_accepting_answers && !status.show_results) {
        console.log('🔓 Answers open - time to answer!');
        statusMessage.innerHTML = '⚡ وقت الإجابة! اختر الإجابة الصحيحة';
        statusMessage.className = 'status-message answering';
        if (timerDisplay) timerDisplay.style.display = 'block';
        
        // تأكد من تحميل السؤال أولاً
        if (questions && questions.length > 0) {
            loadQuestion(status.current_question_id, questions);
        }
        
        if (questionBox) questionBox.style.display = 'block';
        enableOptions();
        startTimer();
    }
    // حالة 4: عرض النتائج
    else if (status.show_results) {
        console.log('🎯 Showing results');
        statusMessage.innerHTML = '🎯 النتائج! شاهد إجابتك';
        statusMessage.className = 'status-message results';
        if (timerDisplay) timerDisplay.style.display = 'none';
        
        if (questionBox) questionBox.style.display = 'block';
        showResults(questions);
        stopTimer();
    }
    
    console.log('📦 Question box display:', questionBox?.style.display);
}
    
   function loadQuestion(questionId, questions) {
    console.log('📥 Loading question:', questionId);
    console.log('📚 Available questions:', questions);
    
    if (!questions || !Array.isArray(questions)) {
        console.error('❌ Invalid questions data');
        return;
    }
    
    // البحث عن السؤال الحالي
    currentQuestion = questions.find(q => q.id == questionId);
    
    if (!currentQuestion) {
        console.error('❌ Question not found:', questionId);
        console.log('🔍 Available question IDs:', questions.map(q => q.id));
        return;
    }
    
    console.log('✅ Question found:', currentQuestion);
    
    const textContent = document.getElementById('textContent');
    const questionText = document.getElementById('questionText');
    const optionsContainer = document.getElementById('optionsContainer');
    
    if (!textContent || !questionText || !optionsContainer) {
        console.error('❌ DOM elements not found');
        return;
    }
    
    // عرض النص إذا كان موجوداً
    if (currentQuestion.text_content) {
        console.log('📄 Text content available');
        textContent.textContent = currentQuestion.text_content;
        textContent.style.display = 'block';
    } else {
        console.log('📄 No text content');
        textContent.style.display = 'none';
    }
    
    // عرض نص السؤال
    questionText.textContent = currentQuestion.question_text;
    console.log('📝 Question text set:', currentQuestion.question_text);
    
    // عرض الخيارات
    optionsContainer.innerHTML = '';
    
    if (currentQuestion.options && Array.isArray(currentQuestion.options)) {
        console.log('🔘 Options available:', currentQuestion.options.length);
        
        currentQuestion.options.forEach(option => {
            const optionBtn = document.createElement('button');
            optionBtn.className = 'option-btn';
            optionBtn.dataset.key = option.option_key;
            optionBtn.onclick = () => selectOption(option.option_key);
            
            optionBtn.innerHTML = `
                <span class="option-key">${option.option_key.toUpperCase()}</span>
                <span style="flex-grow: 1; text-align: right;">${option.option_text}</span>
            `;
            
            optionsContainer.appendChild(optionBtn);
        });
    } else {
        console.error('❌ No options available for question');
        optionsContainer.innerHTML = '<p style="color: #EF4444; text-align: center;">⚠️ لا توجد خيارات متاحة لهذا السؤال</p>';
    }
    
    // إعادة تعيين حالة الإجابة
    selectedOption = null;
    hasAnswered = false;
    const answerStatus = document.getElementById('answerStatus');
    if (answerStatus) {
        answerStatus.style.display = 'none';
    }
    
    console.log('✅ Question loaded successfully');
}
    
    function disableOptions() {
        document.querySelectorAll('.option-btn').forEach(btn => {
            btn.disabled = true;
            btn.classList.remove('selected', 'correct', 'incorrect');
        });
    }
    
    function enableOptions() {
        if (hasAnswered) return;
        
        document.querySelectorAll('.option-btn').forEach(btn => {
            btn.disabled = false;
        });
    }
    
    function selectOption(optionKey) {
        if (hasAnswered) return;
        
        // إلغاء تحديد الخيارات السابقة
        document.querySelectorAll('.option-btn').forEach(btn => {
            btn.classList.remove('selected');
        });
        
        // تحديد الخيار الجديد
        const selectedBtn = document.querySelector(`.option-btn[data-key="${optionKey}"]`);
        selectedBtn.classList.add('selected');
        selectedOption = optionKey;
        
        // إرسال الإجابة
        submitAnswer(optionKey);
    }
    
    async function submitAnswer(optionKey) {
        if (!currentQuestion || hasAnswered) return;
        
        try {
            const response = await fetch('/live/submit-answer', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    team_id: teamId,
                    question_id: currentQuestion.id,
                    selected_option: optionKey
                })
            });
            
            const data = await response.json();
            
            // تعطيل جميع الأزرار بعد الإجابة
            hasAnswered = true;
            document.querySelectorAll('.option-btn').forEach(btn => {
                btn.disabled = true;
            });
            
            // عرض حالة الإجابة
            const answerStatus = document.getElementById('answerStatus');
            answerStatus.style.display = 'block';
            
            if (data.is_correct) {
                answerStatus.innerHTML = '✅ إجابة صحيحة! +10 نقاط';
                answerStatus.style.background = 'rgba(16, 185, 129, 0.2)';
                answerStatus.style.color = '#10B981';
            } else {
                answerStatus.innerHTML = '❌ إجابة خاطئة - حاولي في السؤال التالي';
                answerStatus.style.background = 'rgba(239, 68, 68, 0.2)';
                answerStatus.style.color = '#EF4444';
            }
            
        } catch (error) {
            console.error('Error submitting answer:', error);
            alert('حدث خطأ في إرسال الإجابة');
        }
    }
    
    function showResults() {
        disableOptions();
    }
    
    window.addEventListener('beforeunload', () => {
        eventSource.close();
    });
</script>
@endsection