<?php
require_once __DIR__ . '/../../core/bootstrap.php';
$me = api();

if (!password_verify((string) ($_POST['current_password'] ?? ''), $me['password'])) {
    fail('รหัสผ่านเดิมไม่ถูกต้อง');
}
$password = passwordInput();
if ($password !== (string) ($_POST['password_confirm'] ?? '')) {
    fail('ยืนยันรหัสผ่านไม่ตรงกัน');
}
$version = (int) $me['session_version'] + 1;
User::save(['password' => password_hash($password, PASSWORD_DEFAULT), 'session_version' => $version], (int) $me['id']);
$_SESSION['version'] = $version;
session_regenerate_id(true);
success('เปลี่ยนรหัสผ่านสำเร็จ');
