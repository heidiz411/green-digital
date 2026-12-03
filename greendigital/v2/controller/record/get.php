<?php
require_once __DIR__ . '/../../core/bootstrap.php';
$u = api();
$r = Record::findFor(idInput(), $u);
$r ? success('ok', ['data' => $r]) : fail('ไม่พบข้อมูล', 404);
