<div class="card p-4 mb-4">
    <h2 class="h5">รายงาน<?= staff($user) ? 'ภาพรวม' : 'ของฉัน' ?></h2>

    <?php require __DIR__ . '/../../components/filters.php'; ?>

    <div id="metrics" class="row g-3"></div>
    <p class="small text-secondary mt-3">นับเฉพาะขยะที่ตรวจรับแล้ว · มูลค่าเป็นราคาประเมิน ไม่ใช่ยอดชำระเงิน</p>
    <p id="notifications"></p>

    <div class="row g-4">
        <div class="col-md-6 chart-box">
            <canvas id="typeChart" aria-label="น้ำหนักแยกประเภท"></canvas>
        </div>
        <div class="col-md-6 chart-box">
            <canvas id="monthChart" aria-label="น้ำหนักรายเดือน"></canvas>
        </div>
    </div>

    <a id="dashExport" class="btn btn-outline-success mt-4">ส่งออกรายการตามตัวกรอง</a>
</div>

<div class="card p-4">
    <h2 class="h5">เป้าหมายของฉันเดือนปัจจุบัน</h2>
    <p id="goalSummary"></p>

    <form id="goalForm">
        <label for="target" class="form-label">เป้าหมาย กก.</label>
        <input id="target" name="target" type="number" min="0.001" max="1000000" step="0.001" class="form-control" required>
        <button class="btn btn-success mt-3">บันทึกเป้าหมาย</button>
    </form>

    <p class="small text-secondary mt-3">10 คะแนนต่อกิโลกรัมที่ตรวจรับในเดือนปัจจุบัน ใช้สร้างแรงจูงใจ ไม่ใช่เงิน</p>
</div>
