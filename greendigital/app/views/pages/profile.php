<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-4">
            <h2 class="h5">โปรไฟล์</h2>
            <form id="profileForm" class="authForm" data-action="profile">
                <label class="form-label" for="full_name">ชื่อ–นามสกุล</label>
                <input
                    class="form-control"
                    id="full_name"
                    name="full_name"
                    type="text"
                    value="<?= esc($user['full_name']) ?>"
                    required
                >

                <label class="form-label" for="phone">โทรศัพท์</label>
                <input
                    class="form-control"
                    id="phone"
                    name="phone"
                    type="text"
                    value="<?= esc($user['phone']) ?>"
                >

                <label class="form-label" for="address">ที่อยู่</label>
                <textarea id="address" name="address" class="form-control"><?= esc($user['address']) ?></textarea>

                <button class="btn btn-success mt-3">บันทึก</button>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4">
            <h2 class="h5">เปลี่ยนรหัสผ่าน</h2>
            <form id="changePassForm" class="authForm" data-action="password">
                <label class="form-label" for="old_password">รหัสผ่านเดิม</label>
                <input class="form-control" id="old_password" name="old_password" type="password" required>

                <label class="form-label" for="new_password">รหัสผ่านใหม่</label>
                <input class="form-control" id="new_password" name="new_password" type="password" required minlength="8">

                <button class="btn btn-success mt-3">เปลี่ยนรหัสผ่าน</button>
            </form>

            <hr>

            <h2 class="h5">สร้างรหัสกู้คืนใหม่</h2>
            <form id="recoveryForm" class="authForm" data-action="recovery">
                <label class="form-label" for="recovery_password">ยืนยันรหัสผ่าน</label>
                <input id="recovery_password" class="form-control" type="password" name="old_password" required>

                <button class="btn btn-outline-success mt-3">สร้างรหัสกู้คืน</button>
            </form>
        </div>
    </div>
</div>
