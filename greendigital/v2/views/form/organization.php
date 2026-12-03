<?php require_once __DIR__ . '/../../core/bootstrap.php';
if (!formUser('staff')) return; ?>
<form class="form-ajax" action="controller/organization/save.php" method="post">
    <div class="error-message"></div>
    <input type="hidden" name="id">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="o_name" name="name" required maxlength="120" placeholder="ชื่อ">
        <label for="o_name">ชื่อหน่วยงาน / ชุมชน</label>
    </div>
    <div class="text-end"><button type="submit" class="btn btn-success">บันทึก</button></div>
</form>
