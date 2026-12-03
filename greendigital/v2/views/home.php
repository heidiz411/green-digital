<?php 
defined('APP') or exit;
$total = Record::total();
$members = User::count("active=1 AND role='member'");
$byType = Record::summaryByType();
$news = Content::published(6);
?>
<section class="hero py-5 mb-4">
    <div class="container py-3">
        <h1 class="display-5 fw-bold">Green Digital</h1>
        <p class="lead mb-4">ระบบบันทึกและติดตามการส่งขยะรีไซเคิล ของสถานศึกษาและชุมชน<br>
            บันทึกน้ำหนัก ตรวจรับโดยเจ้าหน้าที่ และดูสรุปผลได้ทันที</p>
        <?php if (isset($user) && $user): ?>
            <a href="?page=records" class="btn btn-light btn-lg">บันทึกขยะ</a>
            <a href="?page=dashboard" class="btn btn-outline-light btn-lg">ดูแดชบอร์ด</a>
        <?php else: ?>
            <a href="?page=register" class="btn btn-light btn-lg">สมัครสมาชิก</a>
            <a href="javascript:;" class="btn btn-outline-light btn-lg btn-open-modal" data-title="เข้าสู่ระบบ"
               data-view="views/form/login.php">เข้าสู่ระบบ</a>
        <?php endif; ?>
    </div>
</section>

<div class="container">
    <div class="row g-3 mb-5 text-center">
        <div class="col-md-4"><div class="card stat-card h-100"><div class="card-body">
            <div class="text-body-secondary">ขยะรีไซเคิลที่ตรวจรับแล้ว</div>
            <div class="display-6 text-success"><?= kg($total['weight']) ?></div><div>กิโลกรัม</div>
        </div></div></div>
        <div class="col-md-4"><div class="card stat-card h-100"><div class="card-body">
            <div class="text-body-secondary">มูลค่ารวม</div>
            <div class="display-6 text-success"><?= money($total['amount']) ?></div><div>บาท</div>
        </div></div></div>
        <div class="col-md-4"><div class="card stat-card h-100"><div class="card-body">
            <div class="text-body-secondary">สมาชิกที่ร่วมโครงการ</div>
            <div class="display-6 text-success"><?= number_format($members) ?></div><div>คน</div>
        </div></div></div>
    </div>

    <h3 class="mb-3">ข่าวสาร / ความรู้</h3>
    <div class="row g-4 mb-5">
        <?php if (!$news): ?>
            <div class="col-12 text-body-secondary">ยังไม่มีข่าวสาร</div>
        <?php endif; foreach ($news as $n): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <?php if ($n['image']): ?>
                        <img src="uploads/<?= esc($n['image']) ?>" class="card-img-top content-img" alt="">
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= esc($n['title']) ?></h5>
                        <p class="card-text text-pre"><?= esc($n['body']) ?></p>
                    </div>
                    <div class="card-footer small text-body-secondary">
                        <?= esc(date('d/m/Y', strtotime($n['publish_at'] ?? $n['created_at']))) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($byType): ?>
        <h3 class="mb-3">สรุปตามประเภทขยะ</h3>
        <table class="table table-bordered bg-white">
            <thead class="table-success"><tr><th>ประเภทขยะ</th><th class="text-end">น้ำหนัก (กก.)</th><th class="text-end">มูลค่า (บาท)</th></tr></thead>
            <tbody>
            <?php foreach ($byType as $t): ?>
                <tr><td><?= esc($t['name']) ?></td><td class="text-end"><?= kg($t['weight']) ?></td><td class="text-end"><?= money($t['amount']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
