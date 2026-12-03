<?php
require 'inc/init.php';
onlyAdmin($user);

$id = (int) ($_GET['id'] ?? 0);
$r = Store::one('SELECT rp.*, u.full_name FROM reports rp JOIN users u ON u.id = rp.user_id WHERE rp.id=?', [$id]);
if (!$r) {
    exit('ไม่พบข้อมูล <a href="report.php">กลับ</a>');
}
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reply = trim($_POST['reply']);
    if ($reply === '') {
        $error = 'กรุณากรอกคำตอบ';
    } else {
        Store::save('reports', ['reply' => $reply, 'is_read' => 1], $id);
        header('Location: report.php');
        exit;
    }
}
require 'inc/header.php';
?>
<h4 class="mb-3">ตอบข้อความ</h4>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<form method="post" style="max-width:600px">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
    <p class="mb-1"><b>จาก:</b> <?= e($r['full_name']) ?> (<?= $r['created_at'] ?>)</p>
    <div class="border rounded p-2 mb-3 bg-light"><?= nl2br(e($r['message'])) ?></div>
    <label class="form-label">คำตอบ</label>
    <textarea name="reply" class="form-control mb-3" rows="4" required><?= e($_POST['reply'] ?? $r['reply']) ?></textarea>
    <button class="btn btn-success">บันทึก</button>
    <a href="report.php" class="btn btn-secondary">ยกเลิก</a>
</form>
<?php require 'inc/footer.php'; ?>
