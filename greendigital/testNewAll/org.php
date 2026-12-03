<?php
require 'inc/init.php';
onlyAdmin($user);

if (isset($_POST['delete'])) {
    if (Store::one('SELECT id FROM records WHERE org_id=?', [$_POST['delete']])) {
        exit('ลบไม่ได้: หน่วยงานนี้มีรายการขยะใช้อยู่ <a href="org.php">กลับ</a>');
    }
    Store::run('DELETE FROM organizations WHERE id=?', [$_POST['delete']]);
    header('Location: org.php');
    exit;
}

$rows = Store::all('SELECT * FROM organizations ORDER BY name');
require 'inc/header.php';
?>
<div class="d-flex justify-content-between mb-3">
    <h4>จัดการหน่วยงาน</h4>
    <a href="org_form.php" class="btn btn-success">+ เพิ่ม</a>
</div>

<table class="table table-bordered table-striped datatable">
    <thead>
        <tr>
            <th>ชื่อหน่วยงาน</th>
            <th>จัดการ</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= e($r['name']) ?></td>
            <td class="text-nowrap">
                <a href="org_form.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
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
