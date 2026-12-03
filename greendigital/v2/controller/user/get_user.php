<?php
require_once __DIR__ . '/../../core/bootstrap.php';
api('admin');

$u = User::find(idInput());
$u ? success('ok', ['data' => User::safe($u)]) : fail('ไม่พบข้อมูลผู้ใช้', 404);
