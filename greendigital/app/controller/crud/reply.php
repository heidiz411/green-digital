<?php

requireStaff($u);
$id = (int) ($_POST['id'] ?? 0);

if (!Store::one('SELECT id FROM reports WHERE id=?', [$id])) {
    fail('ไม่พบรายงาน', 404);
}

Store::save(
    'reports',
    [
        'is_read' => 1,
        'reply' => textInput('reply', 2000),
    ],
    $id
);

$this->ok();
