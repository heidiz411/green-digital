<?php
require_once __DIR__ . '/../../core/bootstrap.php';
$u = api('staff');

$r = Record::findFor(idInput(), $u);
if (!$r) {
    fail('ไม่พบข้อมูล', 404);
}
$status = choiceInput('status', ['pending', 'approved', 'rejected'], 'สถานะ');
$note = textInput('review_note', 255, $status === 'rejected', 'เหตุผลที่ไม่ผ่าน');
Record::review((int) $r['id'], $status, $note, (int) $u['id']);
success('บันทึกผลการตรวจรับสำเร็จ');
