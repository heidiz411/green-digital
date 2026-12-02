<label class="form-label" for="full_name">ชื่อ–นามสกุล</label>
<input class="form-control" id="full_name" name="full_name" type="text" required maxlength="120">

<label class="form-label" for="email">อีเมล</label>
<input class="form-control" id="email" name="email" type="email" required>

<label class="form-label" for="role">บทบาท</label>
<select id="role" name="role" class="form-select">
    <option value="member">สมาชิก</option>
    <option value="staff">เจ้าหน้าที่</option>
    <option value="admin">ผู้ดูแล</option>
</select>

<label class="form-label" for="active">สถานะ</label>
<select id="active" name="active" class="form-select">
    <option value="1">ใช้งาน</option>
    <option value="0">ระงับ</option>
</select>

<div id="newPassword">
    <label class="form-label" for="password">รหัสผ่านเริ่มต้น (เฉพาะเพิ่มสมาชิก)</label>
    <input class="form-control" id="password" name="password" type="password" minlength="8">
</div>
