<?php defined('APP') or exit;
$nav = function (string $p, string $label) use ($page) {
    return '<li class="nav-item"><a class="nav-link' . ($page === $p ? ' active' : '') . '" href="?page=' . $p . '">' . $label . '</a></li>';
};
$manage = ['manage-organization', 'manage-type', 'manage-content', 'manage-user'];
?>
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="?page=home">♻️ Green Digital</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"
                    aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <?= $nav('home', 'หน้าหลัก') ?>
                    <?php if (isset($user) && $user): ?>
                        <?= $nav('dashboard', 'แดชบอร์ด') ?>
                        <?= $nav('records', staff($user) ? 'ตรวจรับขยะ' : 'บันทึกขยะ') ?>
                        <?= $nav('reports', 'แจ้งปัญหา') ?>
                        <?php if (staff($user)): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle<?= in_array($page, $manage, true) ? ' active' : '' ?>"
                                   href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">ข้อมูลหลัก</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="?page=manage-organization">หน่วยงาน</a></li>
                                    <li><a class="dropdown-item" href="?page=manage-type">ประเภทขยะ / ราคา</a></li>
                                    <li><a class="dropdown-item" href="?page=manage-content">ข่าวสาร / ความรู้</a></li>
                                    <?php if (admin($user)): ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="?page=manage-user">จัดการผู้ใช้</a></li>
                                    <?php endif; ?>
                                </ul>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                <div class="d-flex gap-2">
                    <?php if (isset($user) && $user): ?>
                        <a href="?page=profile" class="btn btn-outline-light">
                            <?= esc($user['full_name'] ?? '') ?>
                            <span class="badge text-bg-light ms-1"><?= roleLabel($user['role'] ?? '') ?></span>
                        </a>
                        <a href="?page=logout" class="btn btn-light">ออกจากระบบ</a>
                    <?php else: ?>
                        <a href="javascript:;" id="btn-login" class="btn btn-light btn-open-modal"
                           data-view="views/form/login.php">เข้าสู่ระบบ</a>
                        <a href="?page=register" class="btn btn-outline-light">สมัครสมาชิก</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>
