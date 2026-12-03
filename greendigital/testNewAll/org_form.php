<?php
require 'inc/init.php';
onlyAdmin($user);

$id = (int) ($_GET['id'] ?? 0);
$r = $id ? Store::one('SELECT * FROM organizations WHERE id=?', [$id]) : null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $dup = Store::one('SELECT id FROM organizations WHERE name=? AND id<>?', [$name, $id]);

    if ($name === '' || $dup) {
        $error = 'ชื่อหน่วยงานห้ามว่างหรือซ้ำ';
    } else {
        Store::save('organizations', ['name' => $name], $id);
        header('Location: org.php');
        exit;
    }
    $r = $_POST;
}
require 'inc/header.php';
?>
<h4 class="mb-3"><?= $id ? 'แก้ไข' : 'เพิ่ม' ?>หน่วยงาน</h4>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<form method="post" style="max-width:500px">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
    <label class="form-label">ชื่อหน่วยงาน</label>
    <input name="name" class="form-control mb-3" required value="<?= e($r['name'] ?? '') ?>">
    <button class="btn btn-success">บันทึก</button>
    <a href="org.php" class="btn btn-secondary">ยกเลิก</a>
</form>
<?php require 'inc/footer.php'; ?>
