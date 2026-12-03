<?php defined('APP') or exit;
$u = $user;
$rows = WasteType::all('name');
?>
<div class="container">
    <div class="card mt-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">จัดการประเภทขยะและราคารับซื้อ</h4>
                <button class="btn btn-success btn-open-modal" data-view="views/form/type.php">เพิ่มประเภทขยะ</button>
            </div>
            <div class="alert-message"><!--ข้อความแสดงผลสำเร็จ--></div>
            <form class="form-search" action="controller/search_api.php" method="post">
                <input type="hidden" name="table_db" value="types">
                <div class="row g-2">

                    <div class="col">
                        <div class="form-floating">
                            <input type="text" id="query" name="query" class="form-control" placeholder="กรอกคำค้น">
                            <label for="query">คำค้น</label>
                        </div>
                    </div>
                    <div class="col-auto"><button type="submit" class="btn btn-success h-100">ค้นหา</button></div>
                </div>
            </form>
            <table class="table table-bordered table-hover mt-3 bg-white">
                <thead class="table-success"><tr><th style="width:60px">#</th><th>ประเภทขยะ</th><th class="text-end">ราคา (บาท/กก.)</th><th style="width:160px">การจัดการ</th></tr></thead>
                <tbody id="results"><?php include __DIR__ . '/table/types.php'; ?></tbody>
            </table>
        </div>
    </div>
</div>
