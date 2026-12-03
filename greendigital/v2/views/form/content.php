<?php require_once __DIR__ . '/../../core/bootstrap.php';
if (!formUser('staff')) return; ?>
<form class="form-ajax" action="controller/content/save.php" method="post" enctype="multipart/form-data">
    <div class="error-message"></div>
    <input type="hidden" name="id">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="c_title" name="title" required maxlength="200" placeholder="หัวข้อ">
        <label for="c_title">หัวข้อ</label>
    </div>
    <div class="form-floating mb-3">
        <textarea class="form-control" id="c_body" name="body" required style="height:160px" placeholder="เนื้อหา"></textarea>
        <label for="c_body">เนื้อหา</label>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-md-5 form-floating">
            <input type="datetime-local" class="form-control" id="c_publish" name="publish_at">
            <label for="c_publish">เริ่มเผยแพร่ (ว่าง = ทันที)</label>
        </div>
        <div class="col-md-5 form-floating">
            <input type="datetime-local" class="form-control" id="c_expire" name="expire_at">
            <label for="c_expire">สิ้นสุด (ว่าง = ไม่มีกำหนด)</label>
        </div>
        <div class="col-md-2 form-floating">
            <select class="form-select" id="c_active" name="active">
                <option value="1">แสดง</option>
                <option value="0">ซ่อน</option>
            </select>
            <label for="c_active">สถานะ</label>
        </div>
    </div>
    <div class="mb-3">
        <label for="c_image" class="form-label">รูปประกอบ (JPG/PNG/WEBP ไม่เกิน 2 MB)</label>
        <input type="file" class="form-control" id="c_image" name="image" accept="image/*" data-preview="#c_preview">
        <img id="c_preview" name="image" class="img-thumbnail mt-2 d-none" style="max-width:200px" alt="">
    </div>
    <div class="text-end"><button type="submit" class="btn btn-success">บันทึก</button></div>
</form>
