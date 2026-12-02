<?php

$v = trim($_POST[$key] ?? '');
if ($v === '') {
    return null;
}

$d = DateTime::createFromFormat('!Y-m-d\TH:i', $v);
if (!$d || $d->format('Y-m-d\TH:i') !== $v) {
    fail('วันเวลาไม่ถูกต้อง');
}

return $d->format('Y-m-d H:i:s');
