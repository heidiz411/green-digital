<?php
/**
 * ค้นหาข้อมูลแล้วส่ง HTML ของแถวตารางกลับไปให้ AJAX (แทนที่ <tbody id="results">)
 * ตารางที่ค้นได้กำหนดไว้ในโค้ด (whitelist) พร้อมสิทธิ์ที่ต้องมี
 */
require_once __DIR__ . '/../core/bootstrap.php';

$tables = [
    'users' => 'admin',
    'organizations' => 'staff',
    'types' => 'staff',
    'contents' => 'staff',
    'records' => 'member',
    'reports' => 'member',
];
$table = (string) ($_POST['table_db'] ?? '');
if (!isset($tables[$table])) {
    fail('ไม่พบข้อมูล', 404);
}
$u = api($tables[$table]);
$q = textInput('query', 100, false);

switch ($table) {
    case 'users':
        $rows = User::search((string) ($_POST['column'] ?? ''), $q);
        break;
    case 'organizations':
        $rows = Organization::search($q);
        break;
    case 'types':
        $rows = WasteType::search($q);
        break;
    case 'contents':
        $rows = Content::search($q);
        break;
    case 'records':
        $rows = Record::list($u, [
            'q' => $q,
            'status' => (string) ($_POST['status'] ?? ''),
            'org_id' => (string) ($_POST['org_id'] ?? ''),
            'type_id' => (string) ($_POST['type_id'] ?? ''),
            'from' => (string) ($_POST['from'] ?? ''),
            'to' => (string) ($_POST['to'] ?? ''),
        ]);
        break;
    case 'reports':
        $rows = Report::listFor($u, $q);
        break;
}

ob_start();
include BASE_PATH . '/views/table/' . $table . '.php';
success('ok', ['html' => ob_get_clean(), 'total' => count($rows)]);
