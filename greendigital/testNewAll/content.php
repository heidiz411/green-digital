<?php
require 'inc/init.php';
onlyAdmin($user);

if (isset($_POST['delete'])) {
    Store::run('DELETE FROM contents WHERE id=?', [$_POST['delete']]);
    header('Location: content.php');
    exit;
}

$rows = Store::all('SELECT * FROM contents ORDER BY id DESC');
require 'inc/header.php';
?>
<div class="d-flex justify-content-between mb-3">
    <h4>จัดการข่าวสาร</h4>
    <a href="content_form.php" class="btn btn-success">+ เพิ่ม</a>
</div>

<table class="table table-bordered table-striped datatable">
    <thead>
        <tr>
            <th>หัวข้อ</th>
            <th>เริ่มเผยแพร่</th>
            <th>สิ้นสุด</th>
            <th>สถานะ</th>
            <th>จัดการ</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= e($r['title']) ?></td>
            <td><?= $r['publish_at'] ?? 'ทันที' ?></td>
            <td><?= $r['expire_at'] ?? 'ไม่มีกำหนด' ?></td>
            <td><?= $r['active'] ? 'แสดง' : 'ซ่อน' ?></td>
            <td class="text-nowrap">
                <a href="content_form.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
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
