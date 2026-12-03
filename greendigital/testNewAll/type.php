<?php
require 'inc/init.php';
onlyAdmin($user);

if (isset($_POST['delete'])) {
    if (Store::one('SELECT id FROM records WHERE type_id=?', [$_POST['delete']])) {
        exit('ลบไม่ได้: ประเภทนี้มีรายการขยะใช้อยู่ <a href="type.php">กลับ</a>');
    }
    Store::run('DELETE FROM types WHERE id=?', [$_POST['delete']]);
    header('Location: type.php');
    exit;
}

$rows = Store::all('SELECT * FROM types ORDER BY name');
require 'inc/header.php';
?>
<div class="d-flex justify-content-between mb-3">
    <h4>จัดการประเภทขยะ</h4>
    <a href="type_form.php" class="btn btn-success">+ เพิ่ม</a>
</div>

<table class="table table-bordered table-striped datatable">
    <thead>
        <tr>
            <th>ประเภทขยะ</th>
            <th>ราคา (บาท/กก.)</th>
            <th>จัดการ</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= e($r['name']) ?></td>
            <td class="text-end"><?= number_format($r['price'], 2) ?></td>
            <td class="text-nowrap">
                <a href="type_form.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
                <form method="post" class="d-inline" onsubmit="return confirm('ลบรายการนี้?')">
                    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                    <button name="delete" value="<?= $r['id'] ?>" class="btn btn-danger btn-sm">ลบ</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require 'inc/footer.php'; ?>
