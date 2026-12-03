<?php require_once __DIR__ . '/../../core/bootstrap.php'; ?>
<form class="form-ajax mx-auto" style="max-width:420px" action="controller/user/login_user.php" method="post">
    <div class="text-center mb-3 fs-2">♻️ เข้าสู่ระบบ</div>
    <div class="error-message"></div>
    <div class="form-floating mb-3">
        <input type="email" class="form-control" required id="login_email" name="email" placeholder="อีเมล" autocomplete="username">
        <label for="login_email">อีเมล</label>
    </div>
    <div class="form-floating mb-3">
        <input type="password" class="form-control" required id="login_password" name="password" placeholder="รหัสผ่าน" autocomplete="current-password">
        <label for="login_password">รหัสผ่าน</label>
    </div>
    <button class="btn btn-success w-100 py-2" type="submit">เข้าสู่ระบบ</button>
    <p class="text-center mt-3 mb-0">ยังไม่มีบัญชี? <a href="index.php?page=register">สมัครสมาชิก</a></p>
</form>
