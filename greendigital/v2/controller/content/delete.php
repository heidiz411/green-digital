<?php
require_once __DIR__ . '/../../core/bootstrap.php';
api('staff');
$r = Content::find(idInput());
if (!$r) {
    fail('ไม่พบข้อมูล', 404);
}
Content::delete((int) $r['id']);
deleteUpload($r['image']);
success('ลบข้อมูลสำเร็จ');
