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

spl_autoload_register(function ($class) {
    $file = BASE_PATH . '/model/' . basename($class) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

// ไฟล์ที่อยู่ใน controller/ ตอบกลับเป็น JSON เสมอ
define('IS_API', strpos(str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? ''), '/controller/') !== false);

set_exception_handler(function (Throwable $e) {
    error_log($e);
    $msg = 'เกิดข้อผิดพลาดของระบบ กรุณาลองใหม่';
    if ($e instanceof PDOException && $e->getCode() === '23000') {
        $msg = 'ข้อมูลซ้ำ หรือข้อมูลนี้ถูกใช้งานอยู่ จึงไม่สามารถดำเนินการได้';
    } elseif ($e instanceof PDOException) {
        $msg = 'เชื่อมต่อหรือใช้งานฐานข้อมูลไม่สำเร็จ';
    }
    if (IS_API) {
        respond('error', $msg, [], 500);
    }
    echo '<div class="container mt-5"><div class="alert alert-danger">' . esc($msg) . '</div></div>';
});

/* ---------- การตอบกลับ JSON (รูปแบบเดิมของ app.js: status / message) ---------- */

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

function money($n): string
{
    return number_format((float) $n, 2);
}

function kg($n): string
{
    return number_format((float) $n, 3);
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

function statusBadge(string $status): string
{
    $map = [
        'pending' => ['warning', 'รอตรวจรับ'],
        'approved' => ['success', 'ตรวจรับแล้ว'],
        'rejected' => ['danger', 'ไม่ผ่าน'],
    ];
    [$c, $t] = $map[$status] ?? ['secondary', $status];
    return '<span class="badge text-bg-' . $c . '">' . $t . '</span>';
}

/**
 * ใช้ต้นไฟล์ controller: รับเฉพาะ POST, ตรวจ CSRF, ต้องเข้าสู่ระบบ และตรวจบทบาท
 * $level: 'member' (ทุกคนที่ login), 'staff', 'admin'
 */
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

/** สำหรับ controller ที่ไม่ต้อง login (เข้าสู่ระบบ/สมัครสมาชิก) */
function publicApi(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        fail('ต้องส่งข้อมูลแบบ POST', 405);
    }
    check_csrf();
}

/* ---------- ตรวจข้อมูลนำเข้า ---------- */

function idInput(string $name = 'id'): int
{
    $v = filter_var($_POST[$name] ?? 0, FILTER_VALIDATE_INT);
    return $v && $v > 0 ? $v : 0;
}

function textInput(string $name, int $max = 255, bool $required = true, string $label = ''): string
{
    $v = trim((string) ($_POST[$name] ?? ''));
    if ($required && $v === '') {
        fail('กรุณากรอก ' . ($label ?: $name));
    }
    if (mb_strlen($v) > $max) {
        fail(($label ?: $name) . ' ยาวเกิน ' . $max . ' ตัวอักษร');
    }
    return $v;
}

function numberInput(string $name, string $label, int $decimals, bool $allowZero = false): float
{
    $v = filter_var($_POST[$name] ?? null, FILTER_VALIDATE_FLOAT);
    if ($v === false || !is_finite($v) || ($allowZero ? $v < 0 : $v <= 0) || $v > 1000000) {
        fail('ค่า ' . $label . ' ไม่ถูกต้อง');
    }
    if (abs($v - round($v, $decimals)) > 1e-9) {
        fail($label . ' มีทศนิยมได้ไม่เกิน ' . $decimals . ' ตำแหน่ง');
    }
    return $v;
}

function dateInput(string $name, string $label, bool $noFuture = false): string
{
    $v = (string) ($_POST[$name] ?? '');
    $d = DateTime::createFromFormat('!Y-m-d', $v);
    if (!$d || $d->format('Y-m-d') !== $v) {
        fail($label . ' ไม่ถูกต้อง');
    }
    if ($noFuture && $v > date('Y-m-d')) {
        fail($label . ' ต้องไม่เป็นวันในอนาคต');
    }
    return $v;
}

/** รับค่าจาก input type=datetime-local, คืนค่า null ถ้าว่าง */
function datetimeInput(string $name, string $label): ?string
{
    $v = trim((string) ($_POST[$name] ?? ''));
    if ($v === '') {
        return null;
    }
    $d = DateTime::createFromFormat('!Y-m-d\TH:i', $v) ?: DateTime::createFromFormat('!Y-m-d H:i:s', $v);
    if (!$d) {
        fail($label . ' ไม่ถูกต้อง');
    }
    return $d->format('Y-m-d H:i:s');
}

function emailInput(string $name = 'email'): string
{
    $v = strtolower(textInput($name, 255, true, 'อีเมล'));
    if (!filter_var($v, FILTER_VALIDATE_EMAIL)) {
        fail('อีเมลไม่ถูกต้อง');
    }
    return $v;
}

/** คืนค่า '' เมื่อไม่บังคับและไม่ได้กรอก */
function passwordInput(string $name = 'password', bool $required = true): string
{
    $v = (string) ($_POST[$name] ?? '');
    if ($v === '' && !$required) {
        return '';
    }
    if (strlen($v) < 8 || strlen($v) > 72) {
        fail('รหัสผ่านต้องยาว 8–72 ตัวอักษร');
    }
    return $v;
}

function choiceInput(string $name, array $allowed, string $label): string
{
    $v = (string) ($_POST[$name] ?? '');
    if (!in_array($v, $allowed, true)) {
        fail($label . ' ไม่ถูกต้อง');
    }
    return $v;
}

/* ---------- อัปโหลดรูปภาพ ---------- */

/**
 * รับไฟล์รูป (jpg/png/webp/gif ไม่เกิน 2MB) ตั้งชื่อสุ่ม แล้วคืนชื่อไฟล์
 * ถ้าไม่ได้เลือกไฟล์จะคืนค่า $old เดิม
 */
function uploadImage(string $field, ?string $old = null): ?string
{
    $f = $_FILES[$field] ?? null;
    if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $old;
    }
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
        fail('อัปโหลดไฟล์ไม่สำเร็จ');
    }
    if ($f['size'] > 2 * 1024 * 1024) {
        fail('ไฟล์รูปต้องมีขนาดไม่เกิน 2 MB');
    }
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($types[$mime]) || !getimagesize($f['tmp_name'])) {
        fail('รองรับเฉพาะไฟล์รูป JPG, PNG, WEBP หรือ GIF');
    }
    $name = date('YmdHis') . '_' . bin2hex(random_bytes(6)) . '.' . $types[$mime];
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $name)) {
        fail('บันทึกไฟล์รูปไม่สำเร็จ');
    }
    deleteUpload($old);
    return $name;
}

function deleteUpload(?string $name): void
{
    if ($name && preg_match('/^[\w.-]+$/', $name) && is_file(UPLOAD_DIR . $name)) {
        @unlink(UPLOAD_DIR . $name);
    }
}

/** ใช้ต้นไฟล์ views/form/* ที่โหลดเข้า Modal: คืนผู้ใช้ หรือ null พร้อมแสดงข้อความเตือน */
function formUser(string $level = 'member'): ?array
{
    $u = currentUser();
    if (!$u || ($level === 'staff' && !staff($u)) || ($level === 'admin' && !admin($u))) {
        echo '<div class="alert alert-warning mb-0">ไม่มีสิทธิ์ใช้งานฟอร์มนี้ หรือหมดเวลาการเข้าสู่ระบบ</div>';
        return null;
    }
    return $u;
}
