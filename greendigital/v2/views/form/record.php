<?php require_once __DIR__ . '/../../core/bootstrap.php';
if (!formUser()) return;
$orgs = Organization::all('name');
$types = WasteType::all('name'); ?>
<form class="form-ajax" action="controller/record/save.php" method="post" enctype="multipart/form-data">
    <div class="error-message"></div>
    <input type="hidden" name="id">
    <div class="row g-3">
        <div class="col-md-6 form-floating">
            <select class="form-select" id="r_type" name="type_id" required>
                <option value="">-- เลือก --</option>
                <?php foreach ($types as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= esc($t['name']) ?> (<?= money($t['price']) ?> บาท/กก.)</option>
                <?php endforeach; ?>
            </select>
            <label for="r_type">ประเภทขยะ</label>
        </div>
        <div class="col-md-6 form-floating">
            <select class="form-select" id="r_org" name="org_id" required>
                <option value="">-- เลือก --</option>
                <?php foreach ($orgs as $o): ?>
                    <option value="<?= $o['id'] ?>"><?= esc($o['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <label for="r_org">หน่วยงาน / จุดรับ</label>
        </div>
        <div class="col-md-6 form-floating">
            <input type="number" class="form-control" id="r_weight" name="weight" required min="0.001" step="0.001" placeholder="กก.">
            <label for="r_weight">น้ำหนัก (กก.)</label>
        </div>
        <div class="col-md-6 form-floating">
            <input type="date" class="form-control" id="r_date" name="record_date" required
                   value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>">
            <label for="r_date">วันที่ส่งขยะ</label>
        </div>
        <div class="col-12 form-floating">
            <textarea class="form-control" id="r_note" name="note" maxlength="2000" style="height:80px" placeholder="หมายเหตุ"></textarea>
            <label for="r_note">หมายเหตุ</label>
        </div>
        <div class="col-12">
            <label for="r_image" class="form-label">รูปหลักฐาน (ถ้ามี)</label>
            <input type="file" class="form-control" id="r_image" name="image" accept="image/*" data-preview="#r_preview">
            <img id="r_preview" name="image" class="img-thumbnail mt-2 d-none" style="max-width:200px" alt="">
        </div>
    </div>
    <p class="small text-body-secondary mt-3 mb-0">เมื่อบันทึกหรือแก้ไข รายการจะอยู่ในสถานะ “รอตรวจรับ” จนกว่าเจ้าหน้าที่จะตรวจ</p>
    <div class="text-end mt-2"><button type="submit" class="btn btn-success">บันทึก</button></div>
</form>
