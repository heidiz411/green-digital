<?php
require_once __DIR__ . '/../../core/bootstrap.php';
$u = api();

$id = idInput();
$old = null;
if ($id) {
    $old = Record::findFor($id, $u);
    if (!$old) {
        fail('ไม่พบข้อมูล', 404);
    }
    if ($old['status'] === 'approved') {
        fail('รายการที่ตรวจรับแล้วแก้ไขไม่ได้ ต้องยกเลิกการตรวจรับก่อน');
    }
}
$type = WasteType::find(idInput('type_id'));
$orgId = idInput('org_id');
if (!$type || !Organization::find($orgId)) {
    fail('กรุณาเลือกประเภทขยะและหน่วยงาน');
}
$d = [
    'user_id' => $old['user_id'] ?? $u['id'],
    'org_id' => $orgId,
    'type_id' => $type['id'],
    'weight' => numberInput('weight', 'น้ำหนัก (กก.)', 3),
    'price' => $type['price'],          // ราคา ณ วันที่บันทึก
    'record_date' => dateInput('record_date', 'วันที่ส่งขยะ', true),
    'note' => textInput('note', 2000, false),
    'status' => 'pending',               // แก้ไขแล้วต้องรอตรวจรับใหม่
    'review_note' => '',
    'reviewer_id' => null,
];
$d['image'] = uploadImage('image', $old['image'] ?? null);
Record::save($d, $id);
success($id ? 'แก้ไขข้อมูลสำเร็จ (รอเจ้าหน้าที่ตรวจรับใหม่)' : 'บันทึกข้อมูลสำเร็จ รอเจ้าหน้าที่ตรวจรับ');
