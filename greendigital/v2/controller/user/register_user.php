<?php
require_once __DIR__ . '/../../core/bootstrap.php';
publicApi();

$email = emailInput();
$name = textInput('full_name', 120, true, 'ชื่อ-นามสกุล');
$phone = textInput('phone', 30, false, 'เบอร์โทรศัพท์');
$password = passwordInput();
if ($password !== (string) ($_POST['password_confirm'] ?? '')) {
    fail('ยืนยันรหัสผ่านไม่ตรงกัน');
}
if (User::findByEmail($email)) {
    fail('อีเมลนี้ถูกใช้สมัครแล้ว');
}
// ผู้สมัครคนแรกของระบบจะได้เป็นผู้ดูแลระบบ
$role = User::count() === 0 ? 'admin' : 'member';
User::save([
    'email' => $email,
    'password' => password_hash($password, PASSWORD_DEFAULT),
    'full_name' => $name,
    'phone' => $phone,
    'role' => $role,
    'recovery_hash' => password_hash(bin2hex(random_bytes(24)), PASSWORD_DEFAULT),
]);
success('สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ' . ($role === 'admin' ? ' (บัญชีแรกได้สิทธิ์ผู้ดูแลระบบ)' : ''),
    ['redirect' => 'index.php?page=home&login=1']);
