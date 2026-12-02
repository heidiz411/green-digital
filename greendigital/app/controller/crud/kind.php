<?php

$k = $_POST['kind'] ?? $_GET['kind'] ?? '';
if (!in_array($k, ['types', 'organizations', 'users', 'contents', 'records', 'reports'], true)) {
    fail('รายการไม่ถูกต้อง');
}

return $k;
