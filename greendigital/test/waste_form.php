<?php
require 'inc/init.php';
onlyAdmin($user);

$id = (int) ($_GET['id'] ?? 0);
$r = $id ? Store::one('SELECT * FROM records WHERE id=?', [$id]) : null;
$error = '';

// บันทึก (เพิ่มเมื่อ id = 0, แก้ไขเมื่อ id > 0)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = Store::one('SELECT * FROM types WHERE id=?', [$_POST['type_id']]);
    $weight = (float) $_POST['weight'];
    if (!$type || $weight <= 0 || $_POST['record_date'] > date('Y-m-d')) {
        $error = 'ข้อมูลไม่ถูกต้อง: น้ำหนักต้องมากกว่า 0 และวันที่ต้องไม่เป็นอนาคต';
    } else {
        Store::save('records', [
            'user_id' => $_POST['user_id'],
            'org_id' => $_POST['org_id'],
            'type_id' => $type['id'],
            'weight' => $weight,
            'price' => $r['price'] ?? $type['price'],   // รายการเดิมคงราคาเดิมไว้
            'record_date' => $_POST['record_date'],
            'note' => $_POST['note'],
            'status' => $_POST['status'],
            'reviewer_id' => $_POST['status'] === 'pending' ? null : $user['id'],
        ], $id);
        header('Location: waste.php');
        exit;
    }
    $r = $_POST;
}

$users = Store::all('SELECT id, full_name FROM users WHERE active=1 ORDER BY full_name');
$orgs = Store::all('SELECT * FROM organizations ORDER BY name');
$types = Store::all('SELECT * FROM types ORDER BY name');
$status = ['pending' => 'รอตรวจรับ', 'approved' => 'ตรวจรับแล้ว', 'rejected' => 'ไม่ผ่าน'];

// สร้าง <option> และเลือกค่าเดิมไว้
function options($list, $selected, $label = 'name')
{
    foreach ($list as $k => $v) {
        $value = is_array($v) ? $v['id'] : $k;
        $text = is_array($v) ? $v[$label] : $v;
        $sel = (string) $value === (string) $selected ? 'selected' : '';
        echo "<option value=\"$value\" $sel>" . e($text) . '</option>';
    }
}
require 'inc/header.php';
?>

<h4 class="mb-3"><?= $id ? 'แก้ไขรายการขยะ' : 'เพิ่มรายการขยะ' ?></h4>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<form method="post" class="row g-3" style="max-width:700px">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
    <div class="col-md-6">
        <label class="form-label">ผู้ส่ง</label>
        <select name="user_id" class="form-select"><?php options($users, $r['user_id'] ?? '', 'full_name'); ?></select>
    </div>
    <div class="col-md-6">
        <label class="form-label">หน่วยงาน</label>
        <select name="org_id" class="form-select"><?php options($orgs, $r['org_id'] ?? ''); ?></select>
    </div>
    <div class="col-md-6">
        <label class="form-label">ประเภทขยะ</label>
        <select name="type_id" class="form-select"><?php options($types, $r['type_id'] ?? ''); ?></select>
    </div>
    <div class="col-md-6">
        <label class="form-label">น้ำหนัก (กก.)</label>
        <input type="number" name="weight" step="0.001" min="0.001" class="form-control" required value="<?= e($r['weight'] ?? '') ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">วันที่ส่ง</label>
        <input type="date" name="record_date" class="form-control" required max="<?= date('Y-m-d') ?>"
               value="<?= e($r['record_date'] ?? date('Y-m-d')) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">สถานะ</label>
        <select name="status" class="form-select"><?php options($status, $r['status'] ?? 'pending'); ?></select>
    </div>
    <div class="col-12">
        <label class="form-label">หมายเหตุ</label>
        <textarea name="note" class="form-control"><?= e($r['note'] ?? '') ?></textarea>
    </div>
    <div class="col-12">
        <button class="btn btn-success">บันทึก</button>
        <a href="waste.php" class="btn btn-secondary">ยกเลิก</a>
    </div>
</form>
<?php require 'inc/footer.php'; ?>
