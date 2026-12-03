<?php
require_once __DIR__ . '/../../core/bootstrap.php';
api('staff');
$id = idInput();
if (!Report::find($id)) {
    fail('ไม่พบข้อมูล', 404);
}
Report::save(['reply' => textInput('reply', 2000, true, 'คำตอบ'), 'is_read' => 1], $id);
success('ตอบกลับสำเร็จ');
