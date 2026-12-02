<?php

requireStaff($u);
$r = $this->record((int) ($_POST['id'] ?? 0), $u);
$status = $_POST['status'] ?? '';

if (!in_array($status, ['approved', 'rejected', 'pending'], true)) {
    fail('สถานะไม่ถูกต้อง');
}

Store::save(
    'records',
    [
        'status' => $status,
        'review_note' => textInput('review_note', 255, false),
        'reviewer_id' => $u['id'],
    ],
    $r['id']
);

$this->ok();
