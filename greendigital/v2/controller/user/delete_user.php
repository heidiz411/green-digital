<?php
require_once __DIR__ . '/../../core/bootstrap.php';
$me = api('admin');

$id = idInput();
if ($id === (int) $me['id']) {
    fail('ไม่สามารถลบบัญชีของตนเองได้');
}
if (Record::count('user_id=? OR reviewer_id=?', [$id, $id]) || Report::count('user_id=?', [$id])) {
    fail('ผู้ใช้นี้มีประวัติการบันทึกข้อมูล ให้ใช้การระงับบัญชีแทนการลบ');
}
Store::run('DELETE FROM goals WHERE user_id=?', [$id]);
User::delete($id) ? success('ลบข้อมูลสำเร็จ') : fail('ไม่พบข้อมูลผู้ใช้', 404);
