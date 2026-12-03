<?php
require 'inc/init.php';
onlyAdmin($user);

$id = (int) ($_GET['id'] ?? 0);
$r = $id ? Store::one('SELECT * FROM contents WHERE id=?', [$id]) : null;
$error = '';

// input type="datetime-local" ใช้รูปแบบ 2026-12-03T09:00 ส่วนฐานข้อมูลใช้ 2026-12-03 09:00:00
function toInput($v)
{
    return $v ? date('Y-m-d\TH:i', strtotime($v)) : '';
}
function toDb($v)
{
    return $v ? date('Y-m-d H:i:s', strtotime($v)) : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = [
        'title' => trim($_POST['title']),
        'body' => trim($_POST['body']),
        'publish_at' => toDb($_POST['publish_at']),
        'expire_at' => toDb($_POST['expire_at']),
        'active' => $_POST['active'] ? 1 : 0,
    ];
    if ($d['title'] === '' || $d['body'] === '') {
        $error = 'กรุณากรอกหัวข้อและเนื้อหา';
    } elseif ($d['publish_at'] && $d['expire_at'] && $d['expire_at'] <= $d['publish_at']) {
        $error = 'วันสิ้นสุดต้องอยู่หลังวันเริ่มเผยแพร่';
    } else {
        Store::save('contents', $d, $id);
        header('Location: content.php');
        exit;
    }
    $r = $_POST;
}
require 'inc/header.php';
?>
<h4 class="mb-3"><?= $id ? 'แก้ไข' : 'เพิ่ม' ?>ข่าวสาร</h4>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<form method="post" class="row g-3" style="max-width:700px">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
    <div class="col-12">
        <label class="form-label">หัวข้อ</label>
        <input name="title" class="form-control" required maxlength="200" value="<?= e($r['title'] ?? '') ?>">
    </div>
    <div class="col-12">
        <label class="form-label">เนื้อหา</label>
        <textarea name="body" class="form-control" rows="5" required><?= e($r['body'] ?? '') ?></textarea>
    </div>
    <div class="col-md-5">
        <label class="form-label">เริ่มเผยแพร่ (ว่าง = ทันที)</label>
        <input type="datetime-local" name="publish_at" class="form-control" value="<?= toInput($r['publish_at'] ?? '') ?>">
    </div>
    <div class="col-md-5">
        <label class="form-label">สิ้นสุด (ว่าง = ไม่มีกำหนด)</label>
        <input type="datetime-local" name="expire_at" class="form-control" value="<?= toInput($r['expire_at'] ?? '') ?>">
    </div>
    <div class="col-md-2">
        <label class="form-label">สถานะ</label>
        <select name="active" class="form-select">
            <option value="1">แสดง</option>
            <option value="0" <?= isset($r['active']) && !$r['active'] ? 'selected' : '' ?>>ซ่อน</option>
        </select>
    </div>
    <div class="col-12">
        <button class="btn btn-success">บันทึก</button>
        <a href="content.php" class="btn btn-secondary">ยกเลิก</a>
    </div>
</form>
<?php require 'inc/footer.php'; ?>
