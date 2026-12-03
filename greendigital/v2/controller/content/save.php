<?php
require_once __DIR__ . '/../../core/bootstrap.php';
api('staff');

$id = idInput();
$old = $id ? Content::find($id) : null;
if ($id && !$old) {
    fail('ไม่พบข้อมูล', 404);
}
$d = [
    'title' => textInput('title', 200, true, 'หัวข้อ'),
    'body' => textInput('body', 20000, true, 'เนื้อหา'),
    'publish_at' => datetimeInput('publish_at', 'วันเวลาเผยแพร่'),
    'expire_at' => datetimeInput('expire_at', 'วันเวลาสิ้นสุด'),
    'active' => (int) ($_POST['active'] ?? 0) === 1 ? 1 : 0,
];
if ($d['publish_at'] && $d['expire_at'] && $d['expire_at'] <= $d['publish_at']) {
    fail('วันเวลาสิ้นสุดต้องอยู่หลังวันเวลาเผยแพร่');
}
$d['image'] = uploadImage('image', $old['image'] ?? null);
Content::save($d, $id);
success($id ? 'แก้ไขข้อมูลสำเร็จ' : 'เพิ่มข้อมูลสำเร็จ');
