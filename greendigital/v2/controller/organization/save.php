<?php
require_once __DIR__ . '/../../core/bootstrap.php';
api('staff');
$id = idInput();
if ($id && !Organization::find($id)) {
    fail('ไม่พบข้อมูล', 404);
}
Organization::save(['name' => textInput('name', 120, true, 'ชื่อหน่วยงาน')], $id);
success($id ? 'แก้ไขข้อมูลสำเร็จ' : 'เพิ่มข้อมูลสำเร็จ');
