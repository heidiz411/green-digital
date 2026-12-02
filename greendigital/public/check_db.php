<?php

require __DIR__ . '/../app/models/Store.php';

$n = Store::one('SELECT COUNT(*) total FROM users');
echo 'เชื่อมต่อฐานข้อมูลสำเร็จ · จำนวนสมาชิก ' . (int) $n['total'];
