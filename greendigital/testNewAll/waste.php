<?php
require 'inc/init.php';
onlyAdmin($user);

// ลบ
if (isset($_POST['delete'])) {
    Store::run('DELETE FROM records WHERE id=?', [$_POST['delete']]);
    header('Location: waste.php');
    exit;
}

$rows = Store::all(
    'SELECT r.*, u.full_name, o.name org, t.name type
     FROM records r
     JOIN users u ON u.id = r.user_id
     JOIN organizations o ON o.id = r.org_id
     JOIN types t ON t.id = r.type_id
     ORDER BY r.id DESC'
);
$status = ['pending' => 'รอตรวจรับ', 'approved' => 'ตรวจรับแล้ว', 'rejected' => 'ไม่ผ่าน'];
require 'inc/header.php';
?>
<div class="d-flex justify-content-between mb-3">
    <h4>จัดการขยะ</h4>
    <a href="waste_form.php" class="btn btn-success">+ เพิ่มรายการ</a>
</div>

<table class="table table-bordered table-striped datatable">
    <thead>
    <tr>
        <th>วันที่</th><th>ผู้ส่ง</th><th>ประเภท</th><th>หน่วยงาน</th>
        <th>กก.</th><th>บาท</th><th>สถานะ</th><th>จัดการ</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= $r['record_date'] ?></td>
            <td><?= e($r['full_name']) ?></td>
            <td><?= e($r['type']) ?></td>
            <td><?= e($r['org']) ?></td>
            <td class="text-end"><?= $r['weight'] ?></td>
            <td class="text-end"><?= number_format($r['weight'] * $r['price'], 2) ?></td>
            <td><?= $status[$r['status']] ?></td>
            <td class="text-nowrap">
                <a href="waste_form.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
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
