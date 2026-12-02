<?php

$k = $this->kind();

if ($k === 'records') {
    return Store::records($u, $_GET);
}

if ($k === 'users') {
    if (!admin($u)) {
        fail('เฉพาะผู้ดูแล', 403);
    }

    return Store::all('SELECT id,email,full_name,role,active,created_at FROM users ORDER BY id DESC');
}

if ($k === 'reports') {
    return Store::all(
        'SELECT r.*,u.full_name FROM reports r JOIN users u ON u.id=r.user_id'
        . (staff($u) ? '' : ' WHERE r.user_id=?')
        . ' ORDER BY r.id DESC',
        staff($u) ? [] : [$u['id']]
    );
}

if ($k === 'contents' && !staff($u)) {
    return Store::all(
        'SELECT * FROM contents WHERE active=1 AND (publish_at IS NULL OR publish_at<=?) AND (expire_at IS NULL OR expire_at>?) ORDER BY id DESC',
        [date('Y-m-d H:i:s'), date('Y-m-d H:i:s')]
    );
}

return Store::all("SELECT * FROM $k ORDER BY id DESC");
