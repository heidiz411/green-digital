<?php

$columns = require __DIR__ . '/../modules/' . $page . '/columns.php';
$canAdd = !in_array($page, ['users', 'types', 'organizations', 'contents'], true) || staff($user);
?>
<div
    id="crud"
    class="card p-4"
    data-kind="<?= esc($page) ?>"
    data-staff="<?= staff($user) ? 1 : 0 ?>"
>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h2 class="h5"><?= esc($pageTitle) ?></h2>
        <div>
            <?php if ($canAdd): ?>
                <button id="add" class="btn btn-success">เพิ่มข้อมูล</button>
            <?php endif; ?>
            <button id="export" class="btn btn-outline-success">ส่งออก CSV</button>
        </div>
    </div>

    <?php if ($page === 'records') {
        require __DIR__ . '/../components/filters.php';
    } ?>

    <div class="table-responsive">
        <table id="grid" class="table table-striped w-100">
            <thead>
                <tr>
                    <?php foreach ($columns as [$key, $label]): ?>
                        <th data-field="<?= esc($key) ?>"><?= esc($label) ?></th>
                    <?php endforeach; ?>
                    <th>จัดการ</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../components/modal.php'; ?>
