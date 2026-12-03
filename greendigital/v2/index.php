<?php
define('APP', true);
require_once __DIR__ . '/core/bootstrap.php';

$user = currentUser();
$page = (string) ($_GET['page'] ?? 'home');

if ($page === 'logout') {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php?page=home');
    exit;
}

// หน้าเว็บทั้งหมด => สิทธิ์ที่ต้องมี (guest = ทุกคน, member = ต้องเข้าสู่ระบบ)
$pages = [
    'home' => ['หน้าหลัก', 'guest'],
    'register' => ['สมัครสมาชิก', 'guest'],
    'dashboard' => ['แดชบอร์ด', 'member'],
    'records' => ['บันทึกขยะรีไซเคิล', 'member'],
    'reports' => ['แจ้งปัญหา / ข้อเสนอแนะ', 'member'],
    'profile' => ['ข้อมูลส่วนตัว', 'member'],
    'manage-organization' => ['จัดการหน่วยงาน', 'staff'],
    'manage-type' => ['จัดการประเภทขยะ', 'staff'],
    'manage-content' => ['จัดการข่าวสาร/ความรู้', 'staff'],
    'manage-user' => ['จัดการผู้ใช้', 'admin'],
];
if (!isset($pages[$page])) {
    $page = 'home';
}
[$title, $level] = $pages[$page];

if ($level !== 'guest') {
    if (!$user) {
        header('Location: index.php?page=home&login=1');
        exit;
    }
    if (($level === 'staff' && !staff($user)) || ($level === 'admin' && !admin($user))) {
        http_response_code(403);
        $page = 'forbidden';
    }
}

if ($page === 'register' && $user) {
    header('Location: index.php?page=dashboard');
    exit;
}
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
