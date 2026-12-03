<?php
require 'inc/init.php';
$total = Store::one("SELECT COALESCE(SUM(weight),0) kg, COUNT(*) n FROM records WHERE status='approved'");
$types = Store::all('SELECT * FROM types ORDER BY name');
require 'inc/header.php';
?>
<div class="p-5 mb-4 bg-success-subtle rounded-3">
    <h1>ระบบบันทึกขยะรีไซเคิล</h1>
    <p class="lead">รับซื้อขยะรีไซเคิลแล้วทั้งหมด <b><?= number_format($total['kg'], 3) ?></b> กิโลกรัม
        จาก <?= $total['n'] ?> รายการ</p>
</div>

<h4>ราคารับซื้อ</h4>
<table class="table table-bordered">
    <tr><th>ประเภทขยะ</th><th class="text-end">บาท/กก.</th></tr>
    <?php foreach ($types as $t): ?>
        <tr><td><?= e($t['name']) ?></td><td class="text-end"><?= number_format($t['price'], 2) ?></td></tr>
    <?php endforeach; ?>
</table>
<?php require 'inc/footer.php'; ?>
