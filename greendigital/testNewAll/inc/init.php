<?php
session_start();
require __DIR__ . '/../model/Store.php';

$user = isset($_SESSION['uid'])
    ? Store::one('SELECT * FROM users WHERE id=? AND active=1', [$_SESSION['uid']])
    : null;

// กันการส่งฟอร์มจากเว็บอื่น (ทุกฟอร์ม POST ต้องมี hidden csrf)
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    exit('กรุณาโหลดหน้าใหม่แล้วลองอีกครั้ง');
}

function e($s)
{
    return htmlspecialchars((string) $s);
}

function onlyAdmin($user)
{
    if (!$user || $user['role'] !== 'admin') {
        header('Location: login.php');
        exit;
    }
}
