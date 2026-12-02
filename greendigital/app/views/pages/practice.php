<?php

$stages = [
    [
        'ฐานข้อมูล',
        'เปิด check_db.php แล้วเห็น “เชื่อมต่อฐานข้อมูลสำเร็จ”',
        'check_db.php',
        'app/core/config.php, app/models/Store.php',
    ],
    [
        'Login → Session → Logout',
        'เข้าสู่ระบบเห็นชื่อในหน้าหลัก ออกแล้วเปิด ?page=home ต้องกลับ Login',
        '?page=login',
        'app/controller/auth/login.php, app/views/pages/login.php, asset/js/auth.js',
    ],
    [
        'จัดการ users',
        'เพิ่ม → ค้นหา → เปิดแก้ → ระงับ → บัญชีนั้นเข้าระบบไม่ได้ → คืนสิทธิ์',
        '?page=users',
        'app/modules/users/form.php, columns.php, save.php',
    ],
    [
        'สมาชิกส่วนบุคคล',
        'สมัครแล้ว Login ได้ แก้โปรไฟล์ เปลี่ยนรหัส และกู้คืนด้วยรหัสที่จดไว้',
        '?page=register',
        'app/controller/auth/, app/views/pages/register.php, profile.php, forgot.php',
    ],
    [
        'คัดลอกแม่แบบ types / organizations',
        'เพิ่ม แก้ ค้นหา ลบ ทั้งสองงาน โดยใช้ crud.js เดียวกัน',
        '?page=types',
        'app/modules/types/, app/modules/organizations/',
    ],
    [
        'ส่งขยะและตรวจรับ',
        'สมาชิกเพิ่ม pending เจ้าหน้าที่ตรวจรับ ตรวจว่าถูก ID และสมาชิกแก้ approved ไม่ได้',
        '?page=records',
        'app/modules/records/, app/controller/crud/review.php',
    ],
    [
        'เนื้อหาและรายงานปัญหา',
        'บทความซ่อน/อนาคตไม่แสดงแก่สมาชิก แจ้งปัญหาแล้วเจ้าหน้าที่ตอบได้',
        '?page=contents',
        'app/modules/contents/, app/modules/reports/, app/controller/crud/reply.php',
    ],
    [
        'รายงานและส่งมอบ',
        'ยอด approved ตรงกับคำนวณมือ กราฟ/CSV ตรงตัวกรอง ติดตั้งอีกเครื่องได้',
        '?page=dashboard',
        'app/controller/reports/, asset/js/dashboard.js',
    ],
];
?>
<div class="alert alert-success">ให้จบและทดสอบหนึ่งด่านก่อนเขียนด่านถัดไป ถ้าด่านใหม่เสีย ให้กลับมาทดสอบด่านเดิมทันที</div>

<div class="row g-3">
    <?php foreach ($stages as $i => [$name, $test, $url, $files]): ?>
        <div class="col-md-6">
            <section class="card p-4 h-100">
                <h2 class="h5">ด่าน <?= $i + 1 ?> · <?= esc($name) ?></h2>
                <p><?= esc($test) ?></p>
                <p class="small text-secondary">ไฟล์หลัก: <?= esc($files) ?></p>
                <label class="mb-3">
                    <input class="stage-check" data-stage="<?= $i + 1 ?>" type="checkbox">
                    ทดสอบผ่านแล้ว
                </label>
                <div>
                    <a class="btn btn-success" href="<?= esc($url) ?>">เปิดทดสอบ</a>
                </div>
            </section>
        </div>
    <?php endforeach; ?>
</div>

<p class="small mt-3">เครื่องหมายถูกเป็นบันทึกของผู้ฝึกในเบราว์เซอร์นี้ ไม่ใช่ผลทดสอบอัตโนมัติ ด่าน users ใช้บัญชี admin; ด่านอื่นใช้บทบาทตามงาน</p>

<script>
document.querySelectorAll('.stage-check').forEach(function (box) {
    try {
        box.checked = localStorage.getItem('gd-stage-' + box.dataset.stage) === '1';
        box.addEventListener('change', function () {
            localStorage.setItem('gd-stage-' + box.dataset.stage, box.checked ? '1' : '0');
        });
    } catch (e) {
    }
});
</script>
