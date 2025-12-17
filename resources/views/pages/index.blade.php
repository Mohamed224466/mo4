@extends('layouts.app')

@section('title', 'نظام مسابقة النبوي في اللغة العربية')

@section('styles')
<style>
    .index-body {
        background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
        color: white;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    
    .container {
        max-width: 1200px;
        width: 100%;
        text-align: center;
    }
    
    .header {
        margin-bottom: 50px;
    }
    
    .logo {
        font-size: 3em;
        margin-bottom: 20px;
        color: #60A5FA;
        text-shadow: 0 0 20px rgba(96, 165, 250, 0.5);
    }
    
    .title {
        font-size: 2.5em;
        margin-bottom: 10px;
        color: #F8FAFC;
    }
    
    .subtitle {
        font-size: 1.2em;
        color: #94A3B8;
        margin-bottom: 40px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.6;
    }
    
    .modes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 50px;
    }
    
    .mode-card {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 35px 25px;
        text-decoration: none;
        color: white;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 2px solid transparent;
        display: flex;
        flex-direction: column;
        align-items: center;
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    
    .mode-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: currentColor;
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .mode-card:hover {
        transform: translateY(-10px);
        background: rgba(255, 255, 255, 0.1);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
    }
    
    .mode-card:hover::before {
        opacity: 1;
    }
    
    .teacher-card {
        border-color: #3B82F6;
        color: #60A5FA;
    }
    
    .boys-card {
        border-color: #1E3A8A;
        color: #93C5FD;
    }
    
    .girls-card {
        border-color: #7C3AED;
        color: #C4B5FD;
    }
    
    .tv-card {
        border-color: #10B981;
        color: #34D399;
    }
    
    .add-question-card {
        border-color: #F59E0B;
        color: #FBBF24;
    }
    
    .card-icon {
        font-size: 4em;
        margin-bottom: 20px;
        filter: drop-shadow(0 0 10px currentColor);
    }
    
    .card-title {
        font-size: 1.5em;
        font-weight: bold;
        margin-bottom: 15px;
        color: #F8FAFC;
    }
    
    .card-desc {
        color: #CBD5E1;
        font-size: 0.95em;
        line-height: 1.5;
        flex-grow: 1;
    }
    
    .status {
        margin-top: 40px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        font-size: 0.9em;
        color: #94A3B8;
    }
    
    .footer {
        text-align: center;
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        color: #94A3B8;
        font-size: 0.9em;
    }
    
    .footer .developer {
        color: #60A5FA;
        font-weight: bold;
        margin-top: 5px;
    }
    
    .pulse {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #10B981;
        animation: pulse 2s infinite;
        margin-right: 8px;
    }
    
    @keyframes pulse {
        0% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(1.1); }
        100% { opacity: 1; transform: scale(1); }
    }
    
    @media (max-width: 768px) {
        .container {
            padding: 20px;
        }
        
        .title {
            font-size: 2em;
        }
        
        .modes-grid {
            grid-template-columns: 1fr;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .mode-card {
            padding: 25px 20px;
        }
    }
</style>
@endsection

@section('body-class', 'index-body')

@section('content')
<div class="container">
    <div class="header">
        <div class="logo">📚</div>
        <h1 class="title">مسابقة النبوي في اللغة العربية</h1>
        <p class="subtitle">نظام تفاعلي متكامل للمنافسة بين فريق الأولاد وفريق البنات</p>
    </div>
    
    <div class="modes-grid">
        <a href="{{ route('teacher') }}" class="mode-card teacher-card">
            <div class="card-icon">🎛️</div>
            <div class="card-title">لوحة تحكم الأستاذ</div>
            <div class="card-desc">إدارة المسابقة بالكامل - عرض الأسئلة - فتح الإجابات - عرض النتائج</div>
        </a>
        
        <a href="{{ route('add-question') }}" class="mode-card add-question-card">
            <div class="card-icon">📝</div>
            <div class="card-title">إضافة أسئلة جديدة</div>
            <div class="card-desc">أضف أسئلة جديدة للمسابقة - نصوص شعرية - أسئلة مباشرة - خيارات متعددة</div>
        </a>
        
        <a href="{{ route('boys') }}" class="mode-card boys-card">
            <div class="card-icon">👦</div>
            <div class="card-title">فريق الأولاد</div>
            <div class="card-desc">واجهة المشاركة للفريق الأزرق - الإجابة على الأسئلة - متابعة النقاط</div>
        </a>
        
        <a href="{{ route('girls') }}" class="mode-card girls-card">
            <div class="card-icon">👧</div>
            <div class="card-title">فريق البنات</div>
            <div class="card-desc">واجهة المشاركة للفريق البنفسجي - الإجابة على الأسئلة - متابعة النقاط</div>
        </a>
        
        <a href="{{ route('tv') }}" class="mode-card tv-card">
            <div class="card-icon">📺</div>
            <div class="card-title">شاشة العرض</div>
            <div class="card-desc">العرض التلفزيوني الرئيسي - الأسئلة - النتائج - المنافسة بين الفريقين</div>
        </a>
    </div>
    
    <div class="status">
        <div style="margin-bottom: 10px;">
            <span class="pulse"></span>
            <span>جميع الصفحات متصلة تلقائياً - التحديثات فورية</span>
        </div>
        <div style="margin-bottom: 10px;">
            <span>📱</span>
            <span>متوافق مع جميع الأجهزة: موبايل - تابلت - لاب توب - شاشات كبيرة</span>
        </div>
        <div>
            <span>⚡</span>
            <span>مزامنة مباشرة بين جميع الشاشات بدون أي تأخير</span>
        </div>
    </div>
    
    <div class="footer">
        <p>نظام مسابقة النبوي في اللغة العربية</p>
        <p class="developer">صمم ونفذ بواسطة: محمد إبراهيم</p>
        <p style="font-size: 0.8em; margin-top: 5px;">جميع الحقوق محفوظة © 2025 - 2026</p>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.mode-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>
@endsection