<?php require_once __DIR__ . '/../../core/bootstrap.php';
if (!formUser()) return; ?>
<form class="form-ajax" action="controller/report/save.php" method="post">
    <div class="error-message"></div>
    <div class="form-floating mb-3">
        <textarea class="form-control" id="rp_message" name="message" required maxlength="2000" style="height:140px" placeholder="ข้อความ"></textarea>
        <label for="rp_message">ข้อความถึงเจ้าหน้าที่</label>
    </div>
    <div class="text-end"><button type="submit" class="btn btn-success">ส่งข้อความ</button></div>
</form>
