<?php
require 'inc/init.php';
onlyAdmin($user);

if (isset($_POST['delete'])) {
    $id = $_POST['delete'];
    if ($id == $user['id']) {
        exit('ลบบัญชีของตัวเองไม่ได้ <a href="user.php">กลับ</a>');
    }
    if (Store::one('SELECT id FROM records WHERE user_id=? OR reviewer_id=?', [$id, $id])
        || Store::one('SELECT id FROM reports WHERE user_id=?', [$id])) {
        exit('ลบไม่ได้: ผู้ใช้นี้มีประวัติในระบบ ให้เปลี่ยนสถานะเป็น "ระงับ" แทน <a href="user.php">กลับ</a>');
    }
    Store::run('DELETE FROM goals WHERE user_id=?', [$id]);
    Store::run('DELETE FROM users WHERE id=?', [$id]);
    header('Location: user.php');
    exit;
}

$rows = Store::all('SELECT * FROM users ORDER BY id DESC');
$roles = ['member' => 'สมาชิก', 'staff' => 'เจ้าหน้าที่', 'admin' => 'ผู้ดูแลระบบ'];
require 'inc/header.php';
?>
<div class="d-flex justify-content-between mb-3">
    <h4>จัดการผู้ใช้</h4>
    <a href="user_form.php" class="btn btn-success">+ เพิ่ม</a>
</div>

<table class="table table-bordered table-striped datatable">
    <thead>
        <tr>
            <th>ชื่อ-นามสกุล</th>
            <th>อีเมล</th>
            <th>บทบาท</th>
            <th>สถานะ</th>
            <th>จัดการ</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= e($r['full_name']) ?></td>
            <td><?= e($r['email']) ?></td>
            <td><?= $roles[$r['role']] ?></td>
            <td><?= $r['active'] ? 'ใช้งาน' : 'ระงับ' ?></td>
            <td class="text-nowrap">
                <a href="user_form.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
                <?php if ($r['id'] != $user['id']): ?>
                    <form method="post" class="d-inline" onsubmit="return confirm('ลบรายการนี้?')">
                        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                        <button name="delete" value="<?= $r['id'] ?>" class="btn btn-danger btn-sm">ลบ</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require 'inc/footer.php'; ?>
