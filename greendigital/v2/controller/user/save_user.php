<?php
require_once __DIR__ . '/../../core/bootstrap.php';
$me = api('admin');

$id = idInput();
$old = $id ? User::find($id) : null;
if ($id && !$old) {
    fail('ไม่พบข้อมูลผู้ใช้', 404);
}
$role = choiceInput('role', ['member', 'staff', 'admin'], 'บทบาท');
$active = (int) ($_POST['active'] ?? 0) === 1 ? 1 : 0;
if ($id === (int) $me['id'] && (!$active || $role !== 'admin')) {
    fail('ไม่สามารถระงับหรือลดสิทธิ์บัญชีของตนเองได้');
}
$d = [
    'email' => emailInput(),
    'full_name' => textInput('full_name', 120, true, 'ชื่อ-นามสกุล'),
    'phone' => textInput('phone', 30, false),
    'address' => textInput('address', 1000, false),
    'role' => $role,
    'active' => $active,
];
$dup = User::findByEmail($d['email']);
if ($dup && (int) $dup['id'] !== $id) {
    fail('อีเมลนี้ถูกใช้แล้ว');
}
$password = passwordInput('password', !$old);
if ($password !== '') {
    $d['password'] = password_hash($password, PASSWORD_DEFAULT);
}
if ($old) {
    // เปลี่ยนบทบาท/สถานะ/รหัสผ่าน => บังคับให้ผู้ใช้นั้นเข้าสู่ระบบใหม่
    $changed = $role !== $old['role'] || $active !== (int) $old['active'] || $password !== '';
    $d['session_version'] = (int) $old['session_version'] + ($changed ? 1 : 0);
    if ($id === (int) $me['id']) {
        $_SESSION['version'] = $d['session_version'];
    }
} else {
    $d['recovery_hash'] = password_hash(bin2hex(random_bytes(24)), PASSWORD_DEFAULT);
}
User::save($d, $id);
success($old ? 'แก้ไขข้อมูลสำเร็จ' : 'เพิ่มข้อมูลสำเร็จ');
