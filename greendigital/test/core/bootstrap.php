<?php
/**
 * ไฟล์เริ่มต้นระบบ Green Digital
 * - เปิด session, ตั้งเขตเวลา, โหลด Store (เชื่อมฐานข้อมูลผ่าน core/config.php)
 * - ฟังก์ชันช่วยสำหรับตอบ JSON, ตรวจสิทธิ์, ตรวจข้อมูลนำเข้า และอัปโหลดรูป
 */

date_default_timezone_set('Asia/Bangkok');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_DIR', BASE_PATH . '/uploads/');

require_once BASE_PATH . '/model/Store.php';
require_once BASE_PATH . '/model/Model.php';
function respond(string $status, string $message, array $extra = [], int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => $status, 'message' => $message] + $extra, JSON_UNESCAPED_UNICODE);
    exit;
}

function success(string $message, array $extra = []): void
{
    respond('success', $message, $extra);
}

// Store.php เรียกใช้ fail() เมื่อพบตัวกรองไม่ถูกต้อง
function fail(string $message, int $code = 422): void
{
    respond('error', $message, [], $code);
}

function esc($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function check_csrf(): void
{
    $t = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
        fail('กรุณาโหลดหน้าใหม่แล้วลองอีกครั้ง', 419);
    }
}

/* ---------- ผู้ใช้และสิทธิ์ ---------- */

function currentUser(): ?array
{
    static $cache = false;
    if ($cache !== false) {
        return $cache;
    }
    $cache = null;
    if (empty($_SESSION['uid'])) {
        return null;
    }
    $u = User::find((int) $_SESSION['uid']);
    if (!$u || !$u['active'] || (int) $u['session_version'] !== (int) ($_SESSION['version'] ?? 0)) {
        unset($_SESSION['uid'], $_SESSION['version']);
        return null;
    }
    return $cache = $u;
}

function admin(array $u): bool
{
    return $u['role'] === 'admin';
}

function staff(array $u): bool
{
    return in_array($u['role'], ['admin', 'staff'], true);
}

function roleLabel(string $role): string
{
    return ['admin' => 'ผู้ดูแลระบบ', 'staff' => 'เจ้าหน้าที่', 'member' => 'สมาชิก'][$role] ?? $role;
}

function api(string $level = 'member'): array
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        fail('ต้องส่งข้อมูลแบบ POST', 405);
    }
    check_csrf();
    $u = currentUser();
    if (!$u) {
        fail('กรุณาเข้าสู่ระบบ', 401);
    }
    if (($level === 'staff' && !staff($u)) || ($level === 'admin' && !admin($u))) {
        fail('ไม่มีสิทธิ์เข้าถึง', 403);
    }
    return $u;
}

function publicApi(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        fail('ต้องส่งข้อมูลแบบ POST', 405);
    }
    check_csrf();
}
