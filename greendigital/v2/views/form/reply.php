<?php require_once __DIR__ . '/../../core/bootstrap.php';
if (!formUser('staff')) return; ?>
<form class="form-ajax" action="controller/report/reply.php" method="post">
    <div class="error-message"></div>
    <input type="hidden" name="id">
    <p class="mb-1"><strong>จาก:</strong> <span data-field="full_name"></span></p>
    <div class="border rounded p-2 mb-3 bg-light text-pre" data-field="message"></div>
    <div class="form-floating mb-3">
        <textarea class="form-control" id="rp_reply" name="reply" required maxlength="2000" style="height:120px" placeholder="คำตอบ"></textarea>
        <label for="rp_reply">คำตอบจากเจ้าหน้าที่</label>
    </div>
    <div class="text-end"><button type="submit" class="btn btn-success">ส่งคำตอบ</button></div>
</form>
