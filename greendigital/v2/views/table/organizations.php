<?php defined('BASE_PATH') or exit; if (!$rows): ?>
    <tr><td colspan="3" class="text-center text-body-secondary">ไม่พบข้อมูล</td></tr>
<?php endif; foreach ($rows as $i => $row): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= esc($row['name']) ?></td>
        <td class="text-nowrap">
            <button class="btn btn-warning btn-sm btn-open-modal" data-title="แก้ไขหน่วยงาน"
                    data-id="<?= $row['id'] ?>" data-controller="controller/organization/get.php"
                    data-view="views/form/organization.php">แก้ไข</button>
            <?php if (admin($u)): ?>
                <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $row['id'] ?>"
                        data-controller="controller/organization/delete.php">ลบ</button>
            <?php endif; ?>
        </td>
    </tr>
<?php endforeach; ?>
