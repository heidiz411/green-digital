<?php defined('BASE_PATH') or exit; if (!$rows): ?>
    <tr><td colspan="6" class="text-center text-body-secondary">ไม่พบข้อมูล</td></tr>
<?php endif; foreach ($rows as $i => $row): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?php if ($row['image']): ?><img src="uploads/<?= esc($row['image']) ?>" class="thumb" alt=""><?php endif; ?></td>
        <td><?= esc($row['title']) ?></td>
        <td class="small">
            <?= $row['publish_at'] ? esc(date('d/m/Y H:i', strtotime($row['publish_at']))) : 'ทันที' ?> –
            <?= $row['expire_at'] ? esc(date('d/m/Y H:i', strtotime($row['expire_at']))) : 'ไม่มีกำหนด' ?>
        </td>
        <td><?= $row['active'] ? '<span class="badge text-bg-success">แสดง</span>' : '<span class="badge text-bg-secondary">ซ่อน</span>' ?></td>
        <td class="text-nowrap">
            <button class="btn btn-warning btn-sm btn-open-modal" data-title="แก้ไขข่าวสาร"
                    data-id="<?= $row['id'] ?>" data-controller="controller/content/get.php"
                    data-view="views/form/content.php">แก้ไข</button>
            <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $row['id'] ?>"
                    data-controller="controller/content/delete.php">ลบ</button>
        </td>
    </tr>
<?php endforeach; ?>
