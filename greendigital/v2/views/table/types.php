<?php defined('BASE_PATH') or exit; if (!$rows): ?>
    <tr><td colspan="4" class="text-center text-body-secondary">ไม่พบข้อมูล</td></tr>
<?php endif; foreach ($rows as $i => $row): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= esc($row['name']) ?></td>
        <td class="text-end"><?= money($row['price']) ?></td>
        <td class="text-nowrap">
            <button class="btn btn-warning btn-sm btn-open-modal" data-title="แก้ไขประเภทขยะ"
                    data-id="<?= $row['id'] ?>" data-controller="controller/type/get.php"
                    data-view="views/form/type.php">แก้ไข</button>
            <?php if (admin($u)): ?>
                <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $row['id'] ?>"
                        data-controller="controller/type/delete.php">ลบ</button>
            <?php endif; ?>
        </td>
    </tr>
<?php endforeach; ?>
