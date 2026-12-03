<?php
// ทดสอบการเชื่อมต่อฐานข้อมูล greendigital (ลบไฟล์นี้ออกเมื่อใช้งานจริง)
require_once __DIR__ . '/model/Store.php';
try {
    $tables = Store::all('SHOW TABLES');
    echo 'เชื่อมต่อฐานข้อมูลสำเร็จ พบ ' . count($tables) . ' ตาราง';
} catch (PDOException $e) {
    echo 'เชื่อมต่อฐานข้อมูลไม่สำเร็จ: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
