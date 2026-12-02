<div class="card p-4 auth-card">
    <h2 class="h5">เข้าสู่ระบบ</h2>
    <form id="loginForm" class="authForm" data-action="login">
        <label class="form-label" for="email">อีเมล</label>
        <input class="form-control" id="email" name="email" type="email" required autocomplete="username">

        <label class="form-label" for="password">รหัสผ่าน</label>
        <input class="form-control" id="password" name="password" type="password" required autocomplete="current-password">

        <button class="btn btn-success w-100 mt-4">เข้าสู่ระบบ</button>
    </form>
    <p class="mt-3 mb-0">
        <a href="?page=register">สมัครสมาชิก</a> · <a href="?page=forgot">ลืมรหัสผ่าน</a>
    </p>
</div>
