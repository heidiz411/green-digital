<?php

if (empty($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
    return $old;
}

$f = $_FILES['image'];
if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 3 * 1024 * 1024) {
    fail('ภาพต้องไม่เกิน 3 MB');
}

$mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
$ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;

if (!$ext || !getimagesize($f['tmp_name'])) {
    fail('รองรับภาพ JPG PNG WEBP เท่านั้น');
}

$name = bin2hex(random_bytes(16)) . '.' . $ext;
if (!move_uploaded_file($f['tmp_name'], dirname(__DIR__, 3) . '/storage/' . $name)) {
    fail('บันทึกภาพไม่สำเร็จ', 500);
}

return $name;
