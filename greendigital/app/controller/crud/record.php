<?php

$r = Store::one('SELECT * FROM records WHERE id=?', [$id]);
if (!$r) {
    fail('ไม่พบรายการ', 404);
}
if (!staff($u) && (int) $r['user_id'] !== (int) $u['id']) {
    fail('ไม่มีสิทธิ์', 403);
}

return $r;
