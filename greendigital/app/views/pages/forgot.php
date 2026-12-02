<div class="card p-4 auth-card">
    <h2 class="h5">กู้คืนบัญชี</h2>

    <form id="forgotForm" class="authForm" data-action="recover">
        <label class="form-label" for="email">อีเมล</label>
        <input class="form-control" id="email" name="email" type="email" required>

        <label class="form-label" for="recovery_code">รหัสกู้คืน</label>
        <input class="form-control" id="recovery_code" name="recovery_code" type="text" required>

        <button class="btn btn-success mt-3">ยืนยัน</button>
    </form>

    <form id="resetForm" class="authForm d-none" data-action="reset">
        <label class="form-label" for="new_password">รหัสผ่านใหม่อย่างน้อย 8 ตัว</label>
        <input class="form-control" id="new_password" name="new_password" type="password" required minlength="8">

        <button class="btn btn-success mt-3">ตั้งรหัสผ่านใหม่</button>
    </form>

    <a href="?page=login" class="mt-3">กลับหน้าเข้าสู่ระบบ</a>
</div>
