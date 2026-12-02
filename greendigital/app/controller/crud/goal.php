<?php

$month = $_POST['month'] ?? '';
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
    fail('เดือนไม่ถูกต้อง');
}

$old = Store::one('SELECT id FROM goals WHERE user_id=? AND month=?', [$u['id'], $month]);
Store::save(
    'goals',
    [
        'user_id' => $u['id'],
        'month' => $month,
        'target' => positive('target'),
    ],
    $old['id'] ?? 0
);

$this->ok();
