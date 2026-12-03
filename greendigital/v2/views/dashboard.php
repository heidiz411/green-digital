<?php defined('APP') or exit;
$month = date('Y-m');
$isStaff = staff($user);
$uid = $isStaff ? null : (int) $user['id'];
$monthTotal = Record::total($uid, $month);
$allTotal = Record::total($uid);
$pending = Record::total($uid, null, 'pending');
$byType = Record::summaryByType($uid);
$byOrg = $isStaff ? Record::summaryByOrg($month) : [];
$goal = $isStaff ? null : Goal::forMonth((int) $user['id'], $month);
$percent = $goal && $goal['target'] > 0 ? min(100, round($monthTotal['weight'] / $goal['target'] * 100)) : 0;
$thaiMonths = ['', 'มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];
$monthLabel = $thaiMonths[(int) date('n')] . ' ' . (date('Y') + 543);
?>
<div class="container">
    <h4 class="mt-4 mb-3">แดชบอร์ด <small class="text-body-secondary fs-6"><?= $isStaff ? 'ภาพรวมทั้งระบบ' : 'ของฉัน' ?></small></h4>
    <div class="alert-message"></div>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card stat-card h-100"><div class="card-body">
            <div class="text-body-secondary small">เดือน<?= $monthLabel ?> (กก.)</div>
            <div class="display-6 text-success"><?= kg($monthTotal['weight']) ?></div>
        </div></div></div>
        <div class="col-md-3"><div class="card stat-card h-100"><div class="card-body">
            <div class="text-body-secondary small">มูลค่าเดือนนี้ (บาท)</div>
            <div class="display-6 text-success"><?= money($monthTotal['amount']) ?></div>
        </div></div></div>
        <div class="col-md-3"><div class="card stat-card h-100"><div class="card-body">
            <div class="text-body-secondary small">สะสมทั้งหมด (กก.)</div>
            <div class="display-6"><?= kg($allTotal['weight']) ?></div>
        </div></div></div>
        <div class="col-md-3"><div class="card stat-card h-100"><div class="card-body">
            <div class="text-body-secondary small">รายการรอตรวจรับ</div>
            <div class="display-6 text-warning"><?= number_format($pending['cnt']) ?></div>
            <a href="?page=records" class="small">ไปที่รายการ &raquo;</a>
        </div></div></div>
    </div>

    <?php if (!$isStaff): ?>
        <div class="card mb-4"><div class="card-body">
            <div class="row align-items-center g-3">
                <div class="col-md-7">
                    <h5 class="mb-2">เป้าหมายเดือน<?= $monthLabel ?></h5>
                    <?php if ($goal): ?>
                        <div class="progress mb-1" role="progressbar" style="height:1.5rem" aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar bg-success" style="width: <?= $percent ?>%"><?= $percent ?>%</div>
                        </div>
                        <div class="small text-body-secondary"><?= kg($monthTotal['weight']) ?> / <?= kg($goal['target']) ?> กก. (นับเฉพาะรายการที่ตรวจรับแล้ว)</div>
                    <?php else: ?>
                        <div class="text-body-secondary">ยังไม่ได้ตั้งเป้าหมายของเดือนนี้</div>
                    <?php endif; ?>
                </div>
                <div class="col-md-5">
                    <form class="form-ajax" action="controller/goal/save.php" method="post">
                        <div class="error-message"></div>
                        <input type="hidden" name="month" value="<?= $month ?>">
                        <div class="input-group">
                            <input type="number" class="form-control" name="target" min="0.001" step="0.001" required
                                   placeholder="เป้าหมาย (กก.)" value="<?= $goal ? esc((float) $goal['target']) : '' ?>">
                            <button class="btn btn-success" type="submit">ตั้งเป้าหมาย</button>
                        </div>
                    </form>
                </div>
            </div>
        </div></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="<?= $isStaff ? 'col-lg-6' : 'col-12' ?>">
            <h5>สะสมตามประเภทขยะ (ตรวจรับแล้ว)</h5>
            <table class="table table-bordered bg-white">
                <thead class="table-success"><tr><th>ประเภท</th><th class="text-end">รายการ</th><th class="text-end">กก.</th><th class="text-end">บาท</th></tr></thead>
                <tbody>
                <?php if (!$byType): ?><tr><td colspan="4" class="text-center text-body-secondary">ยังไม่มีข้อมูล</td></tr><?php endif; ?>
                <?php foreach ($byType as $t): ?>
                    <tr><td><?= esc($t['name']) ?></td><td class="text-end"><?= number_format($t['cnt']) ?></td>
                        <td class="text-end"><?= kg($t['weight']) ?></td><td class="text-end"><?= money($t['amount']) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($isStaff): ?>
            <div class="col-lg-6">
                <h5>เดือนนี้ แยกตามหน่วยงาน</h5>
                <table class="table table-bordered bg-white">
                    <thead class="table-success"><tr><th>หน่วยงาน</th><th class="text-end">รายการ</th><th class="text-end">กก.</th><th class="text-end">บาท</th></tr></thead>
                    <tbody>
                    <?php if (!$byOrg): ?><tr><td colspan="4" class="text-center text-body-secondary">ยังไม่มีข้อมูล</td></tr><?php endif; ?>
                    <?php foreach ($byOrg as $o): ?>
                        <tr><td><?= esc($o['name']) ?></td><td class="text-end"><?= number_format($o['cnt']) ?></td>
                            <td class="text-end"><?= kg($o['weight']) ?></td><td class="text-end"><?= money($o['amount']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
