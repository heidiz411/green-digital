<?php
require_once __DIR__ . '/../../core/bootstrap.php';
$u = api();

$r = Record::findFor(idInput(), $u);
if (!$r) {
    fail('ไม่พบข้อมูล', 404);
}
if ($r['status'] === 'approved' && !admin($u)) {
    fail('รายการที่ตรวจรับแล้ว ลบได้เฉพาะผู้ดูแลระบบ');
}
Record::delete((int) $r['id']);
deleteUpload($r['image']);
success('ลบข้อมูลสำเร็จ');
