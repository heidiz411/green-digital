<?php
require_once __DIR__ . '/../../core/bootstrap.php';
publicApi();

$email = emailInput();
$u = User::findByEmail($email);
if (!$u || !$u['active'] || !password_verify((string) ($_POST['password'] ?? ''), $u['password'])) {
    fail('อีเมลหรือรหัสผ่านไม่ถูกต้อง หรือบัญชีถูกระงับ', 401);
}
session_regenerate_id(true);
$_SESSION['uid'] = (int) $u['id'];
$_SESSION['version'] = (int) $u['session_version'];
success('เข้าสู่ระบบสำเร็จ', ['redirect' => 'index.php?page=dashboard']);
