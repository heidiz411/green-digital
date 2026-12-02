<?php

$k = $this->kind();
$id = (int) ($_POST['id'] ?? 0);

if ($k === 'users' || $k === 'reports') {
    fail('ใช้การระงับสมาชิก หรืออ่านและตอบรายงานแทนการลบ');
}

if ($k === 'records') {
    $r = $this->record($id, $u);
    if ($r['status'] === 'approved') {
        fail('ยกเลิกการตรวจรับก่อนลบ');
    }
} else {
    requireStaff($u);
    $r = Store::one("SELECT * FROM $k WHERE id=?", [$id]);
    if (!$r) {
        fail('ไม่พบ', 404);
    }
}

Store::run("DELETE FROM $k WHERE id=?", [$id]);
if (!empty($r['image'])) {
    @unlink(dirname(__DIR__, 3) . '/storage/' . $r['image']);
}

$this->ok();
