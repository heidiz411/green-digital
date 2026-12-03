<?php
require_once __DIR__ . '/../../core/bootstrap.php';
$u = api();
$r = Report::findFor(idInput(), $u);
if (!$r) {
    fail('ไม่พบข้อมูล', 404);
}
if (!staff($u) && $r['reply']) {
    fail('ข้อความที่เจ้าหน้าที่ตอบแล้วลบไม่ได้');
}
Report::delete((int) $r['id']);
success('ลบข้อมูลสำเร็จ');
