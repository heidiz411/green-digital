<div class="card p-4 auth-card">
    <h2 class="h5">สมัครสมาชิก</h2>

    <form id="registerForm" class="authForm" data-action="register">
        <label class="form-label" for="full_name">ชื่อ–นามสกุล</label>
        <input class="form-control" id="full_name" name="full_name" type="text" required maxlength="120">

        <label class="form-label" for="email">อีเมล</label>
        <input class="form-control" id="email" name="email" type="email" required>

        <label class="form-label" for="password">รหัสผ่านอย่างน้อย 8 ตัว</label>
        <input class="form-control" id="password" name="password" type="password" required minlength="8">

        <label class="form-label" for="password_confirm">ยืนยันรหัสผ่าน</label>
        <input class="form-control" id="password_confirm" name="password_confirm" type="password" required>

        <button class="btn btn-success w-100 mt-4">สมัครสมาชิก</button>
    </form>

    <a href="?page=login" class="mt-3">กลับหน้าเข้าสู่ระบบ</a>
</div>
