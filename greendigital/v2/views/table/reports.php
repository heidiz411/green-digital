<?php defined('BASE_PATH') or exit; $isStaff = staff($u);
if (!$rows): ?>
    <tr><td colspan="<?= $isStaff ? 6 : 5 ?>" class="text-center text-body-secondary">ไม่พบข้อมูล</td></tr>
<?php endif; foreach ($rows as $i => $row): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td class="text-nowrap small"><?= esc(date('d/m/Y H:i', strtotime($row['created_at']))) ?></td>
        <?php if ($isStaff): ?><td><?= esc($row['full_name']) ?></td><?php endif; ?>
        <td class="text-pre"><?= esc($row['message']) ?></td>
        <td class="text-pre">
            <?= $row['reply'] ? esc($row['reply']) : '<span class="badge text-bg-warning">รอการตอบกลับ</span>' ?>
        </td>
        <td class="text-nowrap">
            <?php if ($isStaff): ?>
                <button class="btn btn-success btn-sm btn-open-modal" data-title="ตอบกลับ"
                        data-id="<?= $row['id'] ?>" data-controller="controller/report/get.php"
                        data-view="views/form/reply.php"><?= $row['reply'] ? 'แก้คำตอบ' : 'ตอบกลับ' ?></button>
            <?php endif; ?>
            <?php if ($isStaff || !$row['reply']): ?>
                <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $row['id'] ?>"
                        data-controller="controller/report/delete.php">ลบ</button>
            <?php endif; ?>
        </td>
    </tr>
<?php endforeach; ?>
