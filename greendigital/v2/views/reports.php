<?php defined('APP') or exit;
$u = $user ?? [];
$isStaff = staff($u);
$rows = Report::listFor($u);
?>
<div class="container">
    <div class="card mt-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0"><?= $isStaff ? 'ข้อความจากสมาชิก' : 'แจ้งปัญหา / ข้อเสนอแนะ' ?></h4>
                <?php if (!$isStaff): ?>
                    <button class="btn btn-success btn-open-modal" data-title="ส่งข้อความถึงเจ้าหน้าที่" data-view="views/form/report.php">+ ส่งข้อความ</button>
                <?php endif; ?>
            </div>
            <div class="alert-message"></div>
            <form class="form-search" action="controller/search_api.php" method="post">
                <input type="hidden" name="table_db" value="reports">
                <div class="input-group">
                    <input type="text" name="query" class="form-control" placeholder="ค้นหาข้อความ">
                    <button type="submit" class="btn btn-success">ค้นหา</button>
                </div>
            </form>
            <table class="table table-bordered mt-3 bg-white">
                <thead class="table-success">
                <tr><th>#</th><th>วันที่</th><?php if ($isStaff): ?><th>ผู้ส่ง</th><?php endif; ?><th>ข้อความ</th><th>คำตอบจากเจ้าหน้าที่</th><th>การจัดการ</th></tr>
                </thead>
                <tbody id="results"><?php include __DIR__ . '/table/reports.php'; ?></tbody>
            </table>
        </div>
    </div>
</div>
