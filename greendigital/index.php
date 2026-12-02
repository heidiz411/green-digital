<?php
$db = new PDO('mysql:host=mysql_container;dbname=greendigital;charset=utf8mb4', 'root', '');
$password = password_hash('Green1234!', PASSWORD_DEFAULT);
$sql = $db->prepare('UPDATE users SET password = ? WHERE id = ?');
foreach ([1, 2, 3] as $id) {
    $sql->execute([$password, $id]);
}
echo 'ตั้งรหัสผ่านเรียบร้อย';
