<?php
require_once __DIR__ . '/../../core/bootstrap.php';
api('staff');
$r = WasteType::find(idInput());
$r ? success('ok', ['data' => $r]) : fail('ไม่พบข้อมูล', 404);
