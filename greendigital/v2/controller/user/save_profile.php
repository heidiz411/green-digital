<?php
require_once __DIR__ . '/../../core/bootstrap.php';
$me = api();

User::save([
    'full_name' => textInput('full_name', 120, true, 'ชื่อ-นามสกุล'),
    'phone' => textInput('phone', 30, false),
    'address' => textInput('address', 1000, false),
], (int) $me['id']);
success('บันทึกข้อมูลส่วนตัวสำเร็จ');
