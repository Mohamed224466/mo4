@extends('layouts.app')

@section('title', 'لوحة تحكم الأستاذ')

@section('styles')
<style>
    .teacher-body {
        background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
        color: white;
        min-height: 100vh;
        padding: 20px;
        font-family: 'Segoe UI', sans-serif;
    }
    
    /* Header */
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid rgba(255, 255, 255, 0.1);
    }
    
    .header-title {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .header-icon {
        font-size: 2.5em;
        color: #3B82F6;
    }
    
    .header-text h1 {
        font-size: 1.8em;
        margin-bottom: 5px;
        color: #F8FAFC;
    }
    
    .header-text p {
        color: #94A3B8;
        font-size: 0.9em;
    }
    
    /* Scores */
    .scores-container {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }
    
    .score-box {
        padding: 15px 25px;
        border-radius: 12px;
        min-width: 200px;
        text-align: center;
        transition: transform 0.3s;
    }
    
    .score-box:hover {
        transform: scale(1.03);
    }
    
    .boys-score {
        background: linear-gradient(135deg, #1E3A8A, #3B82F6);
        box-shadow: 0 5px 15px rgba(30, 58, 138, 0.3);
    }
    
    .girls-score {
        background: linear-gradient(135deg, #7C3AED, #A855F7);
        box-shadow: 0 5px 15px rgba(124, 58, 237, 0.3);
    }
    
    .score-label {
        font-size: 1em;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .score-value {
        font-size: 2.2em;
        font-weight: bold;
        color: white;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }
    
    .score-star {
        color: #FBBF24;
        margin-right: 5px;
    }
    
    /* Questions Grid */
    .section-title {
        margin: 30px 0 20px 0;
        color: #F8FAFC;
        font-size: 1.4em;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .section-title::before {
        content: '';
        width: 4px;
        height: 20px;
        background: #3B82F6;
        border-radius: 2px;
    }
    
    .questions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .question-card {
        background: rgba(255, 255, 255, 0.07);
        border-radius: 12px;
        padding: 20px;
        border: 2px solid transparent;
        cursor: pointer;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    
    .question-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: #3B82F6;
        transform: scaleX(0);
        transition: transform 0.3s;
    }
    
    .question-card:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }
    
    .question-card:hover::before {
        transform: scaleX(1);
    }
    
    .question-card.selected {
        border-color: #10B981;
        background: rgba(16, 185, 129, 0.1);
    }
    
    .question-card.selected::before {
        background: #10B981;
        transform: scaleX(1);
    }
    
    .question-card.answered {
        border-color: #8B5CF6;
        background: rgba(139, 92, 246, 0.1);
    }
    
    .question-card.answered::before {
        background: #8B5CF6;
        transform: scaleX(1);
    }
    
    .question-text {
        font-weight: 500;
        margin-bottom: 10px;
        color: #F8FAFC;
        line-height: 1.4;
    }
    
    .question-meta {
        display: flex;
        justify-content: space-between;
        margin-top: 15px;
        font-size: 0.9em;
    }
    
    .question-type {
        padding: 4px 10px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        font-size: 0.8em;
    }
    
    .question-points {
        color: #FBBF24;
        font-weight: bold;
    }
    
    /* Controls */
    .controls-container {
        position: sticky;
        bottom: 20px;
        background: rgba(15, 23, 42, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 20px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        margin-top: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }
    
    .controls-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }
    
    .control-btn {
        padding: 16px;
        border: none;
        border-radius: 10px;
        font-size: 1.1em;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: white;
    }
    
    .control-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none !important;
        box-shadow: none !important;
    }
    
    .control-btn:not(:disabled):hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }
    
    .show-btn {
        background: linear-gradient(135deg, #10B981, #34D399);
    }
    
    .open-btn {
        background: linear-gradient(135deg, #3B82F6, #60A5FA);
    }
    
    .results-btn {
        background: linear-gradient(135deg, #F59E0B, #FBBF24);
    }
    
    .next-btn {
        background: linear-gradient(135deg, #8B5CF6, #A78BFA);
    }
    
    /* Status Bar */
    .status-bar {
        margin-top: 20px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }
    
    .status-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #94A3B8;
        font-size: 0.9em;
    }
    
    .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }
    
    .status-dot.live {
        background: #10B981;
        animation: pulse 1.5s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .header {
            flex-direction: column;
            text-align: center;
        }
        
        .scores-container {
            justify-content: center;
        }
        
        .questions-grid {
            grid-template-columns: 1fr;
        }
        
        .controls-grid {
            grid-template-columns: 1fr;
        }
        
        .score-box {
            min-width: 150px;
        }
    }
</style>
@endsection

@section('body-class', 'teacher-body')

@section('content')
<div class="header">
    <div class="header-title">
        <div class="header-icon">🎛️</div>
        <div class="header-text">
            <h1>لوحة تحكم الأستاذ</h1>
            <p>إدارة مسابقة اللغة العربية - تحكم كامل في الأسئلة والنتائج</p>
        </div>
    </div>
    
    <div class="scores-container">
        <div class="score-box boys-score">
            <div class="score-label">
                <span>👦</span>
                <span>فريق الأولاد</span>
            </div>
            <div class="score-value" id="boysScore">
                <span class="score-star">⭐</span>
                <span id="boysScoreValue">0</span>
            </div>
        </div>
        
        <div class="score-box girls-score">
            <div class="score-label">
                <span>👧</span>
                <span>فريق البنات</span>
            </div>
            <div class="score-value" id="girlsScore">
                <span class="score-star">⭐</span>
                <span id="girlsScoreValue">0</span>
            </div>
        </div>
    </div>
</div>

<h2 class="section-title">الأسئلة المتاحة</h2>
<div class="questions-grid" id="questionsGrid">
    <!-- الأسئلة تظهر هنا عبر JavaScript -->
</div>

<div class="controls-container">
    <div class="controls-grid">
        <button class="control-btn show-btn" id="showBtn" onclick="showQuestion()" disabled>
            <span>📢</span>
            <span>عرض السؤال</span>
        </button>
        
        <button class="control-btn open-btn" id="openBtn" onclick="openAnswers()" disabled>
            <span>🔓</span>
            <span>فتح الإجابة</span>
        </button>
        
        <button class="control-btn results-btn" id="resultsBtn" onclick="showResults()" disabled>
            <span>🎯</span>
            <span>عرض النتيجة</span>
        </button>
        
        <button class="control-btn next-btn" id="nextBtn" onclick="nextQuestion()" disabled>
            <span>⏭️</span>
            <span>السؤال التالي</span>
        </button>
    </div>
    
    <div class="status-bar">
        <div class="status-item">
            <span class="status-dot live"></span>
            <span>متصل - جاهز للمسابقة</span>
        </div>
        <div class="status-item">
            <span>📡</span>
            <span>جميع الصفحات متزامنة</span>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let selectedQuestionId = null;
    let currentStatus = null;
    let teamsData = { boys: 0, girls: 0 };
    
    // تحديث مباشر عبر Server-Sent Events
    const eventSource = new EventSource('/live/updates');
    
    eventSource.onmessage = function(event) {
        try {
            const data = JSON.parse(event.data);
            updatePage(data);
        } catch (error) {
            console.error('Error parsing update:', error);
        }
    };
    
    eventSource.onerror = function(error) {
        console.error('EventSource error:', error);
        // محاولة إعادة الاتصال بعد 5 ثواني
        setTimeout(() => {
            if (eventSource.readyState === EventSource.CLOSED) {
                window.location.reload();
            }
        }, 5000);
    };
    
    function updatePage(data) {
        // تحديث النقاط
        if (data.teams) {
            data.teams.forEach(team => {
                if (team.name === 'boys') {
                    document.getElementById('boysScoreValue').textContent = team.total_score;
                    teamsData.boys = team.total_score;
                } else if (team.name === 'girls') {
                    document.getElementById('girlsScoreValue').textContent = team.total_score;
                    teamsData.girls = team.total_score;
                }
            });
        }
        
        // تحديث الحالة
        if (data.status) {
            currentStatus = data.status;
            updateButtons(data.status);
        }
        
        // تحديث قائمة الأسئلة
        if (data.questions) {
            updateQuestionsList(data.questions);
        }
    }
    
    function updateQuestionsList(questions) {
        const container = document.getElementById('questionsGrid');
        if (!container || !questions) return;
        
        container.innerHTML = '';
        
        questions.forEach(question => {
            const isActive = currentStatus && currentStatus.current_question_id === question.id;
            const isAnswered = false; // يمكن إضافة منطق للتحقق من الإجابة
            
            const card = document.createElement('div');
            card.className = `question-card ${isActive ? 'selected' : ''} ${isAnswered ? 'answered' : ''}`;
            card.dataset.id = question.id;
            card.onclick = () => selectQuestion(question.id);
            
            card.innerHTML = `
                <div class="question-text">${question.question_text}</div>
                ${question.text_content ? `<div style="color: #94A3B8; font-size: 0.9em; margin: 10px 0;">${question.text_content.substring(0, 50)}...</div>` : ''}
                <div class="question-meta">
                    <span class="question-type">${question.question_type === 'with_text' ? '📝 مع نص' : '⚡ مباشر'}</span>
                    <span class="question-points">${question.points} ⭐</span>
                </div>
            `;
            
            container.appendChild(card);
        });
    }
    
    function selectQuestion(id) {
        selectedQuestionId = id;
        
        // تحديث التحديد البصري
        document.querySelectorAll('.question-card').forEach(card => {
            card.classList.remove('selected');
        });
        
        const selectedCard = document.querySelector(`.question-card[data-id="${id}"]`);
        if (selectedCard) {
            selectedCard.classList.add('selected');
        }
        
        // تفعيل زر عرض السؤال
        document.getElementById('showBtn').disabled = false;
    }
    
    function updateButtons(status) {
        if (!status) return;
        
        const showBtn = document.getElementById('showBtn');
        const openBtn = document.getElementById('openBtn');
        const resultsBtn = document.getElementById('resultsBtn');
        const nextBtn = document.getElementById('nextBtn');
        
        // زر عرض السؤال
        showBtn.disabled = status.current_question_id !== null;
        
        // زر فتح الإجابة
        openBtn.disabled = !status.current_question_id || status.is_accepting_answers;
        
        // زر عرض النتيجة
        resultsBtn.disabled = !status.is_accepting_answers || status.show_results;
        
        // زر السؤال التالي
        nextBtn.disabled = !status.show_results;
        
        // تحديث النص حسب الحالة
        if (status.current_question_id) {
            showBtn.innerHTML = '<span>🔄</span><span>تغيير السؤال</span>';
        }
    }
    
    async function showQuestion() {
        if (!selectedQuestionId) return;
        
        try {
            const response = await fetch(`/live/show-question/${selectedQuestionId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            if (!response.ok) throw new Error('Network error');
            
            // إضافة تأثير بسيط
            const showBtn = document.getElementById('showBtn');
            const originalHtml = showBtn.innerHTML;
            showBtn.innerHTML = '<span>✅</span><span>تم العرض!</span>';
            
            setTimeout(() => {
                showBtn.innerHTML = originalHtml;
            }, 1500);
            
        } catch (error) {
            alert('حدث خطأ في عرض السؤال');
            console.error(error);
        }
    }
    
    async function openAnswers() {
        try {
            const response = await fetch('/live/open-answers', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            if (!response.ok) throw new Error('Network error');
            
            // تأثير
            const openBtn = document.getElementById('openBtn');
            openBtn.innerHTML = '<span>✅</span><span>مفتوح!</span>';
            
            setTimeout(() => {
                openBtn.innerHTML = '<span>🔓</span><span>فتح الإجابة</span>';
            }, 1000);
            
        } catch (error) {
            alert('حدث خطأ في فتح الإجابة');
            console.error(error);
        }
    }
    
    async function showResults() {
        try {
            const response = await fetch('/live/show-results', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            if (!response.ok) throw new Error('Network error');
            
        } catch (error) {
            alert('حدث خطأ في عرض النتائج');
            console.error(error);
        }
    }
    
    async function nextQuestion() {
        try {
            const response = await fetch('/live/next-question', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            if (!response.ok) throw new Error('Network error');
            
            // إعادة تعيين التحديد
            selectedQuestionId = null;
            document.querySelectorAll('.question-card').forEach(card => {
                card.classList.remove('selected');
            });
            
        } catch (error) {
            alert('حدث خطأ في الانتقال للسؤال التالي');
            console.error(error);
        }
    }
    
    // عند إغلاق الصفحة
    window.addEventListener('beforeunload', () => {
        eventSource.close();
    });
    
    // تحميل أولي للبيانات
    fetch('/live/updates')
        .then(response => response.json())
        .then(data => updatePage(data))
        .catch(error => console.error('Error loading initial data:', error));
</script>
@endsection