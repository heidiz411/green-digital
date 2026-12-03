<?php
require 'inc/init.php';
onlyAdmin($user);

$id = (int) ($_GET['id'] ?? 0);
$r = $id ? Store::one('SELECT * FROM users WHERE id=?', [$id]) : null;
$roles = ['member' => 'สมาชิก', 'staff' => 'เจ้าหน้าที่', 'admin' => 'ผู้ดูแลระบบ'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = [
        'email' => strtolower(trim($_POST['email'])),
        'full_name' => trim($_POST['full_name']),
        'role' => $_POST['role'],
        'active' => $_POST['active'] ? 1 : 0,
    ];
    $password = $_POST['password'];
    $dup = Store::one('SELECT id FROM users WHERE email=? AND id<>?', [$d['email'], $id]);

    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || $d['full_name'] === '' || !isset($roles[$d['role']])) {
        $error = 'กรุณากรอกอีเมลและชื่อให้ถูกต้อง';
    } elseif ($dup) {
        $error = 'อีเมลนี้มีผู้ใช้แล้ว';
    } elseif ((!$id || $password !== '') && strlen($password) < 8) {
        $error = 'รหัสผ่านต้องยาวอย่างน้อย 8 ตัวอักษร';
    } elseif ($id == $user['id'] && ($d['role'] !== 'admin' || !$d['active'])) {
        $error = 'ห้ามลดสิทธิ์หรือระงับบัญชีของตัวเอง';
    } else {
        // ใส่รหัสผ่านเฉพาะตอนเพิ่มใหม่ หรือตอนแก้ไขแล้วกรอกรหัสใหม่ (เว้นว่าง = ใช้รหัสเดิม)
        if ($password !== '') {
            $d['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        Store::save('users', $d, $id);
        header('Location: user.php');
        exit;
    }
    $r = $_POST;
}
require 'inc/header.php';
?>
<h4 class="mb-3"><?= $id ? 'แก้ไข' : 'เพิ่ม' ?>ผู้ใช้</h4>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<form method="post" class="row g-3" style="max-width:700px">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
    <div class="col-md-6">
        <label class="form-label">อีเมล (ใช้เข้าสู่ระบบ)</label>
        <input type="email" name="email" class="form-control" required value="<?= e($r['email'] ?? '') ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">รหัสผ่าน <?= $id ? '(เว้นว่างถ้าไม่เปลี่ยน)' : '' ?></label>
        <input type="password" name="password" class="form-control" minlength="8" <?= $id ? '' : 'required' ?>>
    </div>
    <div class="col-md-6">
        <label class="form-label">ชื่อ-นามสกุล</label>
        <input name="full_name" class="form-control" required value="<?= e($r['full_name'] ?? '') ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">บทบาท</label>
        <select name="role" class="form-select">
            <?php foreach ($roles as $k => $v): ?>
                <option value="<?= $k ?>" <?= ($r['role'] ?? 'member') === $k ? 'selected' : '' ?>><?= $v ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">สถานะ</label>
        <select name="active" class="form-select">
            <option value="1">ใช้งาน</option>
            <option value="0" <?= isset($r['active']) && !$r['active'] ? 'selected' : '' ?>>ระงับ</option>
        </select>
    </div>
    <div class="col-12">
        <button class="btn btn-success">บันทึก</button>
        <a href="user.php" class="btn btn-secondary">ยกเลิก</a>
    </div>
</form>
<?php require 'inc/footer.php'; ?>
