<?php

$k = $this->kind();
$id = (int) ($_POST['id'] ?? 0);
$old = $id ? Store::one("SELECT * FROM $k WHERE id=?", [$id]) : null;
if ($id && !$old) {
    fail('ไม่พบข้อมูล', 404);
}

if (in_array($k, ['types', 'organizations', 'contents'], true)) {
    requireStaff($u);
}

$d = [];

switch ($k) {
    case 'types':
        require __DIR__ . '/../../modules/types/save.php';
        break;

    case 'organizations':
        require __DIR__ . '/../../modules/organizations/save.php';
        break;

    case 'users':
        require __DIR__ . '/../../modules/users/save.php';
        break;

    case 'contents':
        require __DIR__ . '/../../modules/contents/save.php';
        break;

    case 'records':
        require __DIR__ . '/../../modules/records/save.php';
        break;

    case 'reports':
        if ($id) {
            fail('แก้ไขข้อความที่ส่งแล้วไม่ได้');
        }
        $d = [
            'user_id' => $u['id'],
            'message' => textInput('message', 2000),
            'created_at' => date('Y-m-d H:i:s'),
        ];
        break;
}

$newImage = null;
if (in_array($k, ['contents', 'records'], true)) {
    $newImage = $this->upload($old['image'] ?? null);
    $d['image'] = $newImage;
}

try {
    $savedId = Store::save($k, $d, $id);
} catch (Throwable $e) {
    if ($newImage && $newImage !== ($old['image'] ?? null)) {
        @unlink(dirname(__DIR__, 3) . '/storage/' . $newImage);
    }
    throw $e;
}

if ($newImage && !empty($old['image']) && $newImage !== $old['image']) {
    @unlink(dirname(__DIR__, 3) . '/storage/' . $old['image']);
}

jsonOut([
    'success' => true,
    'message' => 'บันทึกเรียบร้อย',
    'id' => $savedId,
]);
