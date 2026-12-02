<?php

$rows = Store::records($u, $_GET);
$kg = 0;
$value = 0;
$byType = [];
$byMonth = [];
$pending = 0;

foreach ($rows as $r) {
    if ($r['status'] === 'pending') {
        $pending++;
    }
    if ($r['status'] !== 'approved') {
        continue;
    }

    $w = (float) $r['weight'];
    $kg += $w;
    $value += $w * (float) $r['price'];
    $byType[$r['type_name']] = ($byType[$r['type_name']] ?? 0) + $w;

    $m = substr($r['record_date'], 0, 7);
    $byMonth[$m] = ($byMonth[$m] ?? 0) + $w;
}

ksort($byMonth);

$month = date('Y-m');
$own = Store::all(
    'SELECT weight FROM records WHERE user_id=? AND status=? AND record_date>=? AND record_date<=?',
    [$u['id'], 'approved', $month . '-01', date('Y-m-t')]
);
$ownKg = round(array_sum(array_column($own, 'weight')), 3);
$goal = Store::one('SELECT target FROM goals WHERE user_id=? AND month=?', [$u['id'], $month]);

$notifications = staff($u)
    ? Store::one('SELECT COUNT(*) n FROM reports WHERE is_read=0')['n']
    : 0;
$newUsers = staff($u)
    ? Store::one('SELECT COUNT(*) n FROM users WHERE created_at>=?', [date('Y-m-d') . ' 00:00:00'])['n']
    : 0;
$members = staff($u)
    ? Store::one('SELECT COUNT(*) n FROM users')['n']
    : null;
$organizations = staff($u)
    ? Store::one('SELECT COUNT(*) n FROM organizations')['n']
    : null;

jsonOut([
    'members' => $members,
    'organizations' => $organizations,
    'records' => count($rows),
    'kg' => round($kg, 3),
    'value' => round($value, 2),
    'pending' => $pending,
    'byType' => $byType,
    'byMonth' => $byMonth,
    'month' => $month,
    'ownKg' => $ownKg,
    'target' => $goal['target'] ?? 0,
    'points' => (int) floor(round($ownKg * 10, 6)),
    'notifications' => $notifications,
    'newUsers' => $newUsers,
]);
