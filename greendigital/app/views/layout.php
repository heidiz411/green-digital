<?php

$pages = [
    'login'         => 'เข้าสู่ระบบ',
    'register'      => 'สมัครสมาชิก',
    'forgot'        => 'กู้คืนบัญชี',
    'home'          => 'หน้าหลัก',
    'practice'      => 'ด่านฝึกทีละส่วน',
    'profile'       => 'โปรไฟล์',
    'users'         => 'จัดการสมาชิก',
    'types'         => 'ประเภทขยะ',
    'organizations' => 'องค์กร',
    'records'       => 'บันทึกขยะ',
    'contents'      => 'ความรู้รักษ์โลก',
    'reports'       => 'แจ้งปัญหา',
    'dashboard'     => 'ภาพรวม',
];

$page = $_GET['page'] ?? ($user ? 'home' : 'login');

if (!isset($pages[$page])) {
    http_response_code(404);
    exit('ไม่พบหน้า');
}

if (!$user && !in_array($page, ['login', 'register', 'forgot', 'practice'], true)) {
    header('Location: ?page=login');
    exit;
}

if (
    ($page === 'users' && !admin($user))
    || (in_array($page, ['types', 'organizations'], true) && !staff($user))
) {
    http_response_code(403);
    exit('ไม่มีสิทธิ์');
}

$pageTitle = $pages[$page];

require __DIR__ . '/../components/head.php';
require __DIR__ . '/../components/navbar.php';
?>
<main class="container">
    <div class="hero">
        <div class="small mb-2">เขียนหนึ่งส่วน • ทดสอบหนึ่งส่วน • ต่อเมื่อผ่าน</div>
        <h1 class="fw-bold"><?= esc($pageTitle) ?></h1>
        <p class="mb-0">Green Digital · ชุดซ้อม PHP + PDO + jQuery</p>
    </div>

    <div id="notice" class="alert d-none" role="status" tabindex="-1"></div>

    <?php
    if (in_array($page, ['users', 'types', 'organizations', 'records', 'contents', 'reports'], true)) {
        require __DIR__ . '/crud.php';
    } else {
        require __DIR__ . '/pages/' . $page . '.php';
    }
    ?>
</main>

<footer class="container">หน่วยน้ำหนัก: กิโลกรัม · ข้อมูลฝึกซ้อม</footer>

<?php require __DIR__ . '/../components/scripts.php'; ?>
