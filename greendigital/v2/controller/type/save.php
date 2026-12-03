<?php
require_once __DIR__ . '/../../core/bootstrap.php';
api('staff');
$id = idInput();
if ($id && !WasteType::find($id)) {
    fail('ไม่พบข้อมูล', 404);
}
WasteType::save([
    'name' => textInput('name', 120, true, 'ชื่อประเภทขยะ'),
    'price' => numberInput('price', 'ราคาต่อกิโลกรัม', 2, true),
], $id);
success($id ? 'แก้ไขข้อมูลสำเร็จ' : 'เพิ่มข้อมูลสำเร็จ');
