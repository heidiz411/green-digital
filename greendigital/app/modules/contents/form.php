<label class="form-label" for="title">หัวข้อ</label>
<input class="form-control" id="title" name="title" type="text" required maxlength="200">

<label class="form-label" for="body">รายละเอียด</label>
<textarea class="form-control" id="body" name="body" rows="3"></textarea>

<label class="form-label" for="publish_at">วันเปิดแสดง (ว่าง = ทันที)</label>
<input class="form-control" id="publish_at" name="publish_at" type="datetime-local">

<label class="form-label" for="expire_at">วันปิดแสดง (ว่าง = ไม่หมดอายุ)</label>
<input class="form-control" id="expire_at" name="expire_at" type="datetime-local">

<label class="form-label" for="active">สถานะ</label>
<select id="active" name="active" class="form-select">
    <option value="1">เผยแพร่</option>
    <option value="0">ซ่อน</option>
</select>

<label class="form-label" for="image">ภาพ JPG PNG WEBP ไม่เกิน 3 MB</label>
<input class="form-control" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
