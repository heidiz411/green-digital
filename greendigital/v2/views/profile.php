<?php defined('APP') or exit; ?>
<div class="container">
    <h4 class="mt-4 mb-3">ข้อมูลส่วนตัว</h4>
    <div class="alert-message"></div>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card"><div class="card-body">
                <form class="form-ajax" action="controller/user/save_profile.php" method="post">
                    <div class="error-message"></div>
                    <div class="mb-3">
                        <label class="form-label">อีเมล</label>
                        <input type="email" class="form-control" value="<?= esc($user['email'] ?? '') ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="p_name" class="form-label">ชื่อ-นามสกุล</label>
                        <input type="text" class="form-control" id="p_name" name="full_name" required maxlength="120" value="<?= esc($user['full_name'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="p_phone" class="form-label">เบอร์โทรศัพท์</label>
                        <input type="text" class="form-control" id="p_phone" name="phone" maxlength="30" value="<?= esc($user['phone'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="p_addr" class="form-label">ที่อยู่</label>
                        <textarea class="form-control" id="p_addr" name="address" rows="3"><?= esc($user['address'] ?? '') ?></textarea>
                    </div>
                    <p class="small text-body-secondary">บทบาท: <?= roleLabel($user['role'] ?? '') ?> · สมัครเมื่อ <?= esc(date('d/m/Y', strtotime($user['created_at'] ?? ''))) ?></p>
                    <button type="submit" class="btn btn-success">บันทึกข้อมูล</button>
                </form>
            </div></div>
        </div>
        <div class="col-lg-5">
            <div class="card"><div class="card-body">
                <h5>เปลี่ยนรหัสผ่าน</h5>
                <form class="form-ajax" action="controller/user/change_password.php" method="post">
                    <div class="error-message"></div>
                    <div class="mb-3">
                        <label for="pw_cur" class="form-label">รหัสผ่านเดิม</label>
                        <input type="password" class="form-control" id="pw_cur" name="current_password" required autocomplete="current-password">
                    </div>
                    <div class="mb-3">
                        <label for="pw_new" class="form-label">รหัสผ่านใหม่</label>
                        <input type="password" class="form-control" id="pw_new" name="password" required minlength="8" maxlength="72" autocomplete="new-password">
                    </div>
                    <div class="mb-3">
                        <label for="pw_new2" class="form-label">ยืนยันรหัสผ่านใหม่</label>
                        <input type="password" class="form-control" id="pw_new2" name="password_confirm" required autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-outline-success">เปลี่ยนรหัสผ่าน</button>
                </form>
            </div></div>
        </div>
    </div>
</div>
