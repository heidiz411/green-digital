<?php
require 'inc/init.php';
onlyAdmin($user);

$id = (int) ($_GET['id'] ?? 0);
$r = $id ? Store::one('SELECT * FROM types WHERE id=?', [$id]) : null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = (float) $_POST['price'];
    $dup = Store::one('SELECT id FROM types WHERE name=? AND id<>?', [$name, $id]);

    if ($name === '' || $price < 0 || $dup) {
        $error = 'ชื่อห้ามว่างหรือซ้ำ และราคาต้องไม่ติดลบ';
    } else {
        Store::save('types', ['name' => $name, 'price' => $price], $id);
        header('Location: type.php');
        exit;
    }
    $r = $_POST;
}
require 'inc/header.php';
?>
<h4 class="mb-3"><?= $id ? 'แก้ไข' : 'เพิ่ม' ?>ประเภทขยะ</h4>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<form method="post" style="max-width:500px">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
    <label class="form-label">ชื่อประเภทขยะ</label>
    <input name="name" class="form-control mb-3" required value="<?= e($r['name'] ?? '') ?>">
    <label class="form-label">ราคา (บาท/กก.)</label>
    <input type="number" name="price" step="0.01" min="0" class="form-control mb-3" required
           value="<?= e($r['price'] ?? '') ?>">
    <button class="btn btn-success">บันทึก</button>
    <a href="type.php" class="btn btn-secondary">ยกเลิก</a>
</form>
<?php require 'inc/footer.php'; ?>
