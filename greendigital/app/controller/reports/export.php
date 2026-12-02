<?php

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="greendigital.csv"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");

if (!$rows) {
    fputcsv($out, ['ไม่มีข้อมูลตามตัวกรอง'], ',', '"', '');
}

if ($rows) {
    fputcsv($out, array_keys($rows[0]), ',', '"', '');

    foreach ($rows as $r) {
        foreach ($r as &$v) {
            if (is_string($v) && preg_match('/^[=+@\-\t\r]/', $v)) {
                $v = "'" . $v;
            }
        }
        unset($v);
        fputcsv($out, $r, ',', '"', '');
    }
}

fclose($out);
exit;
