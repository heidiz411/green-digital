<?php
require_once __DIR__ . '/../../core/bootstrap.php';
$u = api();
Report::save(['user_id' => $u['id'], 'message' => textInput('message', 2000, true, 'ข้อความ')]);
success('ส่งข้อความถึงเจ้าหน้าที่แล้ว');
