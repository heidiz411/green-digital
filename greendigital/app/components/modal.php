<div id="editor" class="modal" tabindex="-1" aria-labelledby="editorTitle">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="editorTitle" class="modal-title fs-5"></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="ปิด"></button>
            </div>
            <div class="modal-body">
                <div id="modalNotice" class="alert alert-danger d-none" role="alert"></div>

                <form id="editForm">
                    <input type="hidden" name="id">
                    <input type="hidden" name="kind" value="<?= esc($page) ?>">
                    <?php require __DIR__ . '/../modules/' . $page . '/form.php'; ?>
                    <img id="recordImage" alt="ภาพประกอบรายการ" class="img-fluid rounded mt-3 d-none" style="max-height:240px">
                    <div class="mt-4">
                        <button id="save" type="submit" class="btn btn-success">บันทึก</button>
                        <button id="delete" type="button" class="btn btn-outline-danger d-none">ลบ</button>
                    </div>
                </form>

                <?php if ($page === 'records' && staff($user)): ?>
                    <form id="reviewForm" class="d-none mt-4 border-top pt-3">
                        <h3 class="h6">ตรวจรับข้อมูลที่บันทึกไว้</h3>
                        <p class="small">หากแก้ข้อมูลด้านบน ให้กดบันทึกแล้วเปิดรายการใหม่ก่อนตรวจรับ</p>
                        <input type="hidden" name="id">

                        <label class="form-label" for="reviewStatus">ผลตรวจ</label>
                        <select id="reviewStatus" name="status" class="form-select">
                            <option value="pending">รอตรวจ</option>
                            <option value="approved">ตรวจรับแล้ว</option>
                            <option value="rejected">ไม่ผ่าน</option>
                        </select>

                        <label class="form-label" for="reviewNote">เหตุผล / หมายเหตุ</label>
                        <textarea id="reviewNote" name="review_note" class="form-control"></textarea>

                        <button class="btn btn-primary mt-3">บันทึกผลตรวจ</button>
                    </form>
                <?php endif; ?>

                <?php if ($page === 'reports' && staff($user)): ?>
                    <form id="replyForm" class="d-none mt-4 border-top pt-3">
                        <h3 class="h6">ตอบกลับ</h3>
                        <input type="hidden" name="id">
                        <textarea name="reply" class="form-control" aria-label="คำตอบ" required></textarea>
                        <button class="btn btn-primary mt-3">ตอบและทำเครื่องหมายอ่านแล้ว</button>
                    </form>
                <?php elseif ($page === 'reports'): ?>
                    <p id="replyText" class="mt-3"></p>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
            </div>
        </div>
    </div>
</div>
