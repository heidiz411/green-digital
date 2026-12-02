<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand brand" href="?">♻ GREEN DIGITAL</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="เปิดเมนู">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="?page=practice">คู่มือระบบ</a>
                <?php if ($user): ?>
                    <a class="nav-link" href="?page=home">หน้าหลัก</a>
                    <a class="nav-link" href="?page=dashboard">ภาพรวม</a>
                    <a class="nav-link" href="?page=records">บันทึกขยะ</a>
                    <a class="nav-link" href="?page=contents">ความรู้รักษ์โลก</a>
                    <a class="nav-link" href="?page=reports">แจ้งปัญหา</a>
                    <?php if (staff($user)): ?>
                        <a class="nav-link" href="?page=types">ประเภทขยะ</a>
                        <a class="nav-link" href="?page=organizations">องค์กร</a>
                    <?php endif; ?>
                    <?php if (admin($user)): ?>
                        <a class="nav-link" href="?page=users">สมาชิก</a>
                    <?php endif; ?>
                </div>
                <a class="nav-link" href="?page=profile"><?= esc($user['full_name']) ?></a>
                <button id="logout" class="btn btn-outline-light">ออกจากระบบ</button>
            <?php else: ?>
                </div>
                <a class="nav-link" href="?page=login">เข้าสู่ระบบ</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
