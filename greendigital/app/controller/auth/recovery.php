<?php
if (!password_verify($_POST["old_password"] ?? "", $u["password"])) {
    fail("รหัสผ่านเดิมไม่ถูกต้อง");
}
$code = bin2hex(random_bytes(12));
Store::save(
    "users",
    ["recovery_hash" => password_hash($code, PASSWORD_DEFAULT), "session_version" => (int) $u["session_version"] + 1],
    $u["id"],
);
$_SESSION["version"] = (int) $u["session_version"] + 1;
jsonOut(["success" => true, "message" => "เก็บรหัสกู้คืนใหม่นี้ไว้ รหัสเดิมใช้ไม่ได้แล้ว", "recovery_code" => $code]);
