<?php

$id = (int) ($_GET['id'] ?? 0);
$k = $this->kind();

if ($k === 'records') {
    return $this->record($id, $u);
}

foreach ($this->listing($u) as $r) {
    if ((int) $r['id'] === $id) {
        return $r;
    }
}

fail('ไม่พบข้อมูล', 404);
