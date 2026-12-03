<?php defined('BASE_PATH') or exit; if (!$rows): ?>
    <tr><td colspan="7" class="text-center text-body-secondary">ไม่พบข้อมูล</td></tr>
<?php endif; foreach ($rows as $i => $row): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= esc($row['full_name']) ?></td>
        <td><?= esc($row['email']) ?></td>
        <td><?= esc($row['phone']) ?></td>
        <td><?= roleLabel($row['role']) ?></td>
        <td><?= $row['active'] ? '<span class="badge text-bg-success">ใช้งาน</span>' : '<span class="badge text-bg-secondary">ระงับ</span>' ?></td>
        <td class="text-nowrap">
            <button class="btn btn-warning btn-sm btn-open-modal" data-title="แก้ไขผู้ใช้"
                    data-id="<?= $row['id'] ?>" data-controller="controller/user/get_user.php"
                    data-view="views/form/user.php">แก้ไข</button>
            <?php if ((int) $row['id'] !== (int) $u['id']): ?>
                <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $row['id'] ?>"
                        data-controller="controller/user/delete_user.php">ลบ</button>
            <?php endif; ?>
        </td>
    </tr>
<?php endforeach; ?>
