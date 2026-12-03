<?php
define('APP', true);                      // ให้ไฟล์ใน views รู้ว่าถูกเรียกผ่าน index
require_once __DIR__ . '/core/bootstrap.php';
$user = currentUser();
$page = (string) ($_GET['page'] ?? 'home');

$pages = [                                // 'ชื่อหน้า' => [ชื่อเรื่อง, สิทธิ์]
    'home'      => ['หน้าหลัก', 'guest'],
    'register'  => ['สมัครสมาชิก', 'guest'],
    'dashboard' => ['แดชบอร์ด', 'member'],
    // ... เพิ่มทีละ Session
];

if (!isset($pages[$page])) {
    $page = 'home';
}
[$title, $level] = $pages[$page];

if ($level !== 'guest' && !$user) { 
    header('Location: index.php?page=home&login=1'); exit; 
}
// staff / admin ตรวจเพิ่มด้วย staff($user) / admin($user) → หน้า forbidden
?>
<!doctype html>
<html lang="th" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= esc(csrf_token()) ?>">
    <title><?= esc($title) ?> | Green Digital ระบบบันทึกขยะรีไซเคิล</title>
    <link href="assets/vendor/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<?php include 'views/inc/header.php'; ?>

<main class="flex-grow-1">
    <?php
    if ($page === 'forbidden') {
        echo '<div class="container mt-5"><div class="alert alert-danger">ไม่มีสิทธิ์เข้าถึงหน้านี้</div></div>';
    } else {
        include 'views/' . $page . '.php';
    }
    ?>
</main>

<?php include 'views/inc/footer.php'; ?>

<script src="assets/vendor/jquery-3.7.1.min.js"></script>
<script src="assets/vendor/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
<?php include 'views/inc/modal.php'; ?>
<?php if (!$user && isset($_GET['login'])): ?>
    <script>$(function () { $('#btn-login').trigger('click'); });</script>
<?php endif; ?>
</body>
</html>