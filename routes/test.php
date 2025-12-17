<?php
// test database connection
try {
    $db = new PDO('mysql:host=127.0.0.1;dbname=quiz_system', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ اتصال ناجح بقاعدة البيانات!<br>";
    
    // اختبار قراءة الجداول
    $tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "📊 الجداول الموجودة: " . implode(', ', $tables) . "<br>";
    
    // اختبار قراءة الفرق
    $teams = $db->query("SELECT * FROM teams")->fetchAll();
    echo "👥 عدد الفرق: " . count($teams) . "<br>";
    
} catch(PDOException $e) {
    echo "❌ خطأ في الاتصال: " . $e->getMessage();
}
?>