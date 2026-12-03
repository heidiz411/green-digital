<?php
require_once __DIR__ . '/../../core/bootstrap.php';
api('admin');
$id = idInput();
if (Record::count('type_id=?', [$id])) {
    fail('ประเภทขยะนี้มีรายการบันทึกอยู่ ไม่สามารถลบได้');
}
WasteType::delete($id) ? success('ลบข้อมูลสำเร็จ') : fail('ไม่พบข้อมูล', 404);
