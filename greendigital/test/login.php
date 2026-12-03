<?php
require 'inc/init.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = Store::one('SELECT * FROM users WHERE email=? AND active=1', [$_POST['email'] ?? '']);
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = $u['id'];
        header('Location: ' . ($u['role'] === 'admin' ? 'waste.php' : 'index.php'));
        exit;
    }
    $error = 'อีเมลหรือรหัสผ่านไม่ถูกต้อง';
}
require 'inc/header.php';
?>
<div class="mx-auto" style="max-width:400px">
    <h4 class="mb-3">เข้าสู่ระบบ</h4>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
        <input type="email" name="email" class="form-control mb-2" placeholder="อีเมล" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="รหัสผ่าน" required>
        <button class="btn btn-success w-100">เข้าสู่ระบบ</button>
    </form>
</div>
<?php require 'inc/footer.php'; ?>
