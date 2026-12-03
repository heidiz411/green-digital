<?php
require 'inc/init.php';
$total = Store::one("SELECT COALESCE(SUM(weight),0) kg, COUNT(*) n FROM records WHERE status='approved'");
$types = Store::all('SELECT * FROM types ORDER BY name');
$news = Store::all(
    'SELECT * FROM contents WHERE active=1
     AND (publish_at IS NULL OR publish_at <= NOW())
     AND (expire_at IS NULL OR expire_at > NOW())
     ORDER BY id DESC LIMIT 6'
);
require 'inc/header.php';
?>
<div class="p-5 mb-4 bg-success-subtle rounded-3">
    <h1>ระบบบันทึกขยะรีไซเคิล</h1>
    <p class="lead">รับซื้อขยะรีไซเคิลแล้วทั้งหมด <b><?= number_format($total['kg'], 3) ?></b> กิโลกรัม
        จาก <?= $total['n'] ?> รายการ</p>
</div>

<?php if ($news): ?>
    <h4>ข่าวสาร</h4>
    <div class="row g-3 mb-4">
        <?php foreach ($news as $n): ?>
            <div class="col-md-4">
                <div class="card h-100"><div class="card-body">
                    <h5><?= e($n['title']) ?></h5>
                    <p class="mb-0"><?= nl2br(e($n['body'])) ?></p>
                </div></div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<h4>ราคารับซื้อ</h4>
<table class="table table-bordered">
    <tr>
        <th>ประเภทขยะ</th>
        <th class="text-end">บาท/กก.</th>
    </tr>
    <?php foreach ($types as $t): ?>
        <tr><td><?= e($t['name']) ?></td><td class="text-end"><?= number_format($t['price'], 2) ?></td></tr>
    <?php endforeach; ?>
</table>
<?php require 'inc/footer.php'; ?>
