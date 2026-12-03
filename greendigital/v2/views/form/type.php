<?php require_once __DIR__ . '/../../core/bootstrap.php';
if (!formUser('staff')) return; ?>
<form class="form-ajax" action="controller/type/save.php" method="post">
    <div class="error-message"></div>
    <input type="hidden" name="id">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="t_name" name="name" required maxlength="120" placeholder="ชื่อ">
        <label for="t_name">ชื่อประเภทขยะ</label>
    </div>
    <div class="form-floating mb-3">
        <input type="number" class="form-control" id="t_price" name="price" required min="0" step="0.01" placeholder="ราคา">
        <label for="t_price">ราคารับซื้อ (บาท/กก.)</label>
    </div>
    <p class="small text-body-secondary">การเปลี่ยนราคาไม่กระทบรายการที่บันทึกไปแล้ว (ระบบเก็บราคา ณ วันที่บันทึก)</p>
    <div class="text-end"><button type="submit" class="btn btn-success">บันทึก</button></div>
</form>
