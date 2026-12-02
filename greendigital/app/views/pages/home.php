<div class="card p-4">
    <h2 class="h4">เข้าสู่ระบบสำเร็จ</h2>
    <p>สวัสดี <strong><?= esc($user['full_name']) ?></strong></p>
    <p>อีเมล: <?= esc($user['email']) ?> · บทบาท: <?= esc($user['role']) ?></p>

    <div class="alert alert-success">ยินดีต้อนรับเข้าสู่ระบบ Green Digital</div>

    <div>
        <a class="btn btn-success" href="?page=records">บันทึกขยะ</a>
        <?php if (admin($user)): ?>
            <a class="btn btn-outline-success" href="?page=users">จัดการสมาชิก</a>
        <?php endif; ?>
        <a class="btn btn-outline-success" href="?page=dashboard">ดูภาพรวม</a>
    </div>
</div>
