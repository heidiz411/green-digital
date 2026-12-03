<?php
require_once __DIR__ . '/../../core/bootstrap.php';
api('staff');
$r = Content::find(idInput());
if (!$r) {
    fail('ไม่พบข้อมูล', 404);
}
// แปลงให้ใส่ใน input type=datetime-local ได้
foreach (['publish_at', 'expire_at'] as $k) {
    $r[$k] = $r[$k] ? date('Y-m-d\TH:i', strtotime($r[$k])) : '';
}
success('ok', ['data' => $r]);
