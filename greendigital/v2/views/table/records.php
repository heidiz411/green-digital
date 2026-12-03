<?php defined('BASE_PATH') or exit; $isStaff = staff($u); $cols = $isStaff ? 10 : 9;
if (!$rows): ?>
    <tr><td colspan="<?= $cols ?>" class="text-center text-body-secondary">ไม่พบข้อมูล</td></tr>
<?php endif; foreach ($rows as $i => $row): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td class="text-nowrap"><?= esc(date('d/m/Y', strtotime($row['record_date']))) ?></td>
        <?php if ($isStaff): ?><td><?= esc($row['full_name']) ?></td><?php endif; ?>
        <td><?= esc($row['type_name']) ?></td>
        <td><?= esc($row['organization']) ?></td>
        <td class="text-end"><?= kg($row['weight']) ?></td>
        <td class="text-end"><?= money($row['weight'] * $row['price']) ?></td>
        <td>
            <?= statusBadge($row['status']) ?>
            <?php if ($row['review_note'] !== ''): ?><div class="small text-body-secondary"><?= esc($row['review_note']) ?></div><?php endif; ?>
        </td>
        <td><?php if ($row['image']): ?><a href="uploads/<?= esc($row['image']) ?>" target="_blank"><img src="uploads/<?= esc($row['image']) ?>" class="thumb" alt=""></a><?php endif; ?></td>
        <td class="text-nowrap">
            <?php if ($isStaff): ?>
                <button class="btn btn-success btn-sm btn-open-modal" data-title="ตรวจรับรายการ"
                        data-id="<?= $row['id'] ?>" data-controller="controller/record/get.php"
                        data-view="views/form/review.php">ตรวจรับ</button>
            <?php endif; ?>
            <?php if ($row['status'] !== 'approved'): ?>
                <button class="btn btn-warning btn-sm btn-open-modal" data-title="แก้ไขรายการ"
                        data-id="<?= $row['id'] ?>" data-controller="controller/record/get.php"
                        data-view="views/form/record.php">แก้ไข</button>
            <?php endif; ?>
            <?php if ($row['status'] !== 'approved' || admin($u)): ?>
                <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $row['id'] ?>"
                        data-controller="controller/record/delete.php">ลบ</button>
            <?php endif; ?>
        </td>
    </tr>
<?php endforeach; ?>
