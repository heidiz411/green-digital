<section class="hero py-5">
    <div class="container py-3">
        <h1 class="display-5 fw-bold">Green Digital</h1>
        <p class="lead mb-4">ระบบบันทึกและติดตามการส่งขยะรีไซเคิล ของสถานศึกษาและชุมชน<br>
            บันทึกน้ำหนัก ตรวจรับโดยเจ้าหน้าที่ และดูสรุปผลได้ทันที</p>
        <?php if (isset($user) && $user): ?>
            <a href="?page=records" class="btn btn-light btn-lg">บันทึกขยะ</a>
            <a href="?page=dashboard" class="btn btn-outline-light btn-lg">ดูแดชบอร์ด</a>
        <?php else: ?>
            <a href="?page=register" class="btn btn-light btn-lg">สมัครสมาชิก</a>
            <a href="javascript:;" class="btn btn-outline-light btn-lg btn-open-modal" data-title="เข้าสู่ระบบ"
               data-view="views/form/login.php">เข้าสู่ระบบ</a>
        <?php endif; ?>
    </div>
</section>