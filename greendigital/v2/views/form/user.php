<?php require_once __DIR__ . '/../../core/bootstrap.php';
if (!formUser('admin')) return; ?>
<form class="form-ajax" action="controller/user/save_user.php" method="post">
    <div class="error-message"></div>
    <input type="hidden" name="id">
    <div class="row g-3">
        <div class="col-md-6 form-floating">
            <input type="email" class="form-control" id="u_email" name="email" required placeholder="อีเมล">
            <label for="u_email">อีเมล (ใช้เข้าสู่ระบบ)</label>
        </div>
        <div class="col-md-6 form-floating">
            <input type="password" class="form-control" id="u_password" name="password" required data-optional-on-edit
                   minlength="8" maxlength="72" placeholder="รหัสผ่าน" autocomplete="new-password">
            <label for="u_password">รหัสผ่าน <span class="only-edit d-none">(เว้นว่างถ้าไม่เปลี่ยน)</span></label>
        </div>
        <div class="col-md-6 form-floating">
            <input type="text" class="form-control" id="u_full_name" name="full_name" required maxlength="120" placeholder="ชื่อ">
            <label for="u_full_name">ชื่อ-นามสกุล</label>
        </div>
        <div class="col-md-6 form-floating">
            <input type="text" class="form-control" id="u_phone" name="phone" maxlength="30" placeholder="โทร">
            <label for="u_phone">เบอร์โทรศัพท์</label>
        </div>
        <div class="col-12 form-floating">
            <textarea class="form-control" id="u_address" name="address" style="height:80px" placeholder="ที่อยู่"></textarea>
            <label for="u_address">ที่อยู่</label>
        </div>
        <div class="col-md-6 form-floating">
            <select class="form-select" id="u_role" name="role" required>
                <option value="member">สมาชิก</option>
                <option value="staff">เจ้าหน้าที่</option>
                <option value="admin">ผู้ดูแลระบบ</option>
            </select>
            <label for="u_role">บทบาท</label>
        </div>
        <div class="col-md-6 form-floating">
            <select class="form-select" id="u_active" name="active">
                <option value="1">ใช้งาน</option>
                <option value="0">ระงับ</option>
            </select>
            <label for="u_active">สถานะบัญชี</label>
        </div>
    </div>
    <div class="text-end mt-3"><button type="submit" class="btn btn-success">บันทึก</button></div>
</form>
