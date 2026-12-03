<?php
require_once __DIR__ . '/../../core/bootstrap.php';
$u = api();
$month = (string) ($_POST['month'] ?? date('Y-m'));
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
    fail('เดือนไม่ถูกต้อง');
}
Goal::set((int) $u['id'], $month, numberInput('target', 'เป้าหมาย (กก.)', 3));
success('บันทึกเป้าหมายสำเร็จ');
