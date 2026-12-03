<?php
require 'inc/init.php';
onlyAdmin($user);

if (isset($_POST['delete'])) {
    Store::run('DELETE FROM reports WHERE id=?', [$_POST['delete']]);
    header('Location: report.php');
    exit;
}

$rows = Store::all(
    'SELECT rp.*, u.full_name FROM reports rp
     JOIN users u ON u.id = rp.user_id
     ORDER BY rp.is_read, rp.id DESC'
);
require 'inc/header.php';
?>
<h4 class="mb-3">แจ้งปัญหา / ข้อเสนอแนะ</h4>

<table class="table table-bordered table-striped datatable">
    <thead>
        <tr>
            <th>วันที่</th>
            <th>ผู้ส่ง</th>
            <th>ข้อความ</th>
            <th>คำตอบ</th>
            <th>จัดการ</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= $r['created_at'] ?></td>
            <td><?= e($r['full_name']) ?></td>
            <td><?= nl2br(e($r['message'])) ?></td>
            <td><?= $r['reply'] ? nl2br(e($r['reply'])) : '<span class="badge text-bg-warning">รอตอบ</span>' ?></td>
            <td class="text-nowrap">
                <a href="report_form.php?id=<?= $r['id'] ?>" class="btn btn-success btn-sm">ตอบ</a>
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
