<?php require_once __DIR__ . '/../../core/bootstrap.php';
if (!formUser('staff')) return; ?>
<form class="form-ajax" action="controller/record/review.php" method="post">
    <div class="error-message"></div>
    <input type="hidden" name="id">
    <table class="table table-sm">
        <tr><th style="width:35%">ผู้ส่ง</th><td data-field="full_name"></td></tr>
        <tr><th>ประเภทขยะ</th><td data-field="type_name"></td></tr>
        <tr><th>หน่วยงาน</th><td data-field="organization"></td></tr>
        <tr><th>น้ำหนัก (กก.)</th><td data-field="weight"></td></tr>
        <tr><th>ราคา (บาท/กก.)</th><td data-field="price"></td></tr>
        <tr><th>วันที่ส่ง</th><td data-field="record_date"></td></tr>
        <tr><th>หมายเหตุ</th><td data-field="note" class="text-pre"></td></tr>
    </table>
    <img name="image" class="img-thumbnail mb-3 d-none" style="max-width:240px" alt="รูปหลักฐาน">
    <div class="form-floating mb-3">
        <select class="form-select" id="rv_status" name="status" required>
            <option value="approved">ตรวจรับแล้ว (ผ่าน)</option>
            <option value="rejected">ไม่ผ่าน</option>
            <option value="pending">รอตรวจรับ (ยกเลิกผลตรวจ)</option>
        </select>
        <label for="rv_status">ผลการตรวจรับ</label>
    </div>
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="rv_note" name="review_note" maxlength="255" placeholder="หมายเหตุ">
        <label for="rv_note">หมายเหตุ / เหตุผล (จำเป็นเมื่อไม่ผ่าน)</label>
    </div>
    <div class="text-end"><button type="submit" class="btn btn-success">บันทึกผล</button></div>
</form>
