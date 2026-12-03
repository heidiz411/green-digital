<?php defined('APP') or exit;
$u = $user ?? [];
$isStaff = staff($u);
$filters = ['status' => $isStaff ? 'pending' : ''];
$rows = Record::list($u, $filters);
$orgs = Organization::all('name');
$types = WasteType::all('name');
?>
<div class="container">
    <div class="card mt-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0"><?= $isStaff ? 'ตรวจรับขยะรีไซเคิล' : 'บันทึกขยะรีไซเคิลของฉัน' ?></h4>
                <button class="btn btn-success btn-open-modal" data-view="views/form/record.php">+ บันทึกการส่งขยะ</button>
            </div>
            <div class="alert-message"></div>
            <form class="form-search" action="controller/search_api.php" method="post">
                <input type="hidden" name="table_db" value="records">
                <div class="row g-2">
                    <div class="col-md-2">
                        <select name="status" class="form-select" aria-label="สถานะ">
                            <option value="">ทุกสถานะ</option>
                            <option value="pending" <?= $filters['status'] === 'pending' ? 'selected' : '' ?>>รอตรวจรับ</option>
                            <option value="approved">ตรวจรับแล้ว</option>
                            <option value="rejected">ไม่ผ่าน</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="type_id" class="form-select" aria-label="ประเภทขยะ">
                            <option value="">ทุกประเภท</option>
                            <?php foreach ($types as $t): ?><option value="<?= $t['id'] ?>"><?= esc($t['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="org_id" class="form-select" aria-label="หน่วยงาน">
                            <option value="">ทุกหน่วยงาน</option>
                            <?php foreach ($orgs as $o): ?><option value="<?= $o['id'] ?>"><?= esc($o['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2"><input type="date" name="from" class="form-control" aria-label="ตั้งแต่วันที่" title="ตั้งแต่วันที่"></div>
                    <div class="col-md-2"><input type="date" name="to" class="form-control" aria-label="ถึงวันที่" title="ถึงวันที่"></div>
                    <div class="col-md-2"><input type="text" name="query" class="form-control" placeholder="คำค้น"></div>
                    <div class="col-12 text-end">
                        <button type="button" class="btn btn-outline-secondary btn-search-reset">ล้าง</button>
                        <button type="submit" class="btn btn-success">ค้นหา</button>
                    </div>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-bordered table-hover mt-3 bg-white">
                    <thead class="table-success">
                    <tr>
                        <th>#</th><th>วันที่</th><?php if ($isStaff): ?><th>ผู้ส่ง</th><?php endif; ?>
                        <th>ประเภท</th><th>หน่วยงาน</th><th class="text-end">กก.</th><th class="text-end">บาท</th>
                        <th>สถานะ</th><th>รูป</th><th>การจัดการ</th>
                    </tr>
                    </thead>
                    <tbody id="results"><?php include __DIR__ . '/table/records.php'; ?></tbody>
                </table>
            </div>
            <div class="small text-body-secondary">พบ <span id="result-total"><?= count($rows) ?></span> รายการ</div>
        </div>
    </div>
</div>
