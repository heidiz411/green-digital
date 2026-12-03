<?php defined('APP') or exit; ?>
<div class="container" style="max-width:560px">
    <div class="card mt-4 shadow-sm">
        <div class="card-body p-4">
            <h4 class="mb-3">สมัครสมาชิก</h4>
            <form class="form-ajax" action="controller/user/register_user.php" method="post">
                <div class="error-message"></div>
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="reg_email" name="email" required placeholder="อีเมล" autocomplete="username">
                    <label for="reg_email">อีเมล (ใช้เข้าสู่ระบบ)</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="reg_name" name="full_name" required maxlength="120" placeholder="ชื่อ">
                    <label for="reg_name">ชื่อ-นามสกุล</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="reg_phone" name="phone" maxlength="30" placeholder="โทร">
                    <label for="reg_phone">เบอร์โทรศัพท์</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="reg_pw" name="password" required minlength="8" maxlength="72" placeholder="รหัสผ่าน" autocomplete="new-password">
                    <label for="reg_pw">รหัสผ่าน (อย่างน้อย 8 ตัวอักษร)</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="reg_pw2" name="password_confirm" required placeholder="ยืนยัน" autocomplete="new-password">
                    <label for="reg_pw2">ยืนยันรหัสผ่าน</label>
                </div>
                <button type="submit" class="btn btn-success w-100 py-2">สมัครสมาชิก</button>
            </form>
        </div>
    </div>
</div>
