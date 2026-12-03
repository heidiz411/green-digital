<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Green Digital</title>
    <link href="assets/vendor/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/datatables.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">♻️ Green Digital</a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">หน้าหลัก</a></li>
            <?php if ($user && $user['role'] === 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="waste.php">จัดการขยะ</a></li>
            <?php endif; ?>
        </ul>
        <?php if ($user): ?>
            <span class="navbar-text text-white me-3"><?= e($user['full_name']) ?></span>
            <a class="btn btn-light btn-sm" href="logout.php">ออกจากระบบ</a>
        <?php else: ?>
            <a class="btn btn-light btn-sm" href="login.php">เข้าสู่ระบบ</a>
        <?php endif; ?>
    </div>
</nav>
<div class="container">
