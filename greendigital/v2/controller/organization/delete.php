<?php
require_once __DIR__ . '/../../core/bootstrap.php';
api('admin');
$id = idInput();
if (Record::count('org_id=?', [$id])) {
    fail('หน่วยงานนี้มีรายการบันทึกขยะอยู่ ไม่สามารถลบได้');
}
Organization::delete($id) ? success('ลบข้อมูลสำเร็จ') : fail('ไม่พบข้อมูล', 404);
