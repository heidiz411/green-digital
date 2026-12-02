<?php
if (empty($_SESSION["reset_uid"]) || ($_SESSION["reset_until"] ?? 0) < time()) {
    fail("กรุณายืนยันรหัสกู้คืนอีกครั้ง", 403);
}
$pwd = passwordInput("new_password");
$code = bin2hex(random_bytes(12));
$u = Store::one("SELECT * FROM users WHERE id=?", [$_SESSION["reset_uid"]]);
if (!$u || !$u["active"] || (int) $u["session_version"] !== ($_SESSION["reset_version"] ?? 0)) {
    fail("กรุณายืนยันการกู้คืนอีกครั้ง", 403);
}
Store::save(
    "users",
    [
        "password" => password_hash($pwd, PASSWORD_DEFAULT),
        "recovery_hash" => password_hash($code, PASSWORD_DEFAULT),
        "session_version" => $u["session_version"] + 1,
    ],
    $u["id"],
);
unset($_SESSION["reset_uid"], $_SESSION["reset_until"], $_SESSION["uid"]);
jsonOut(["success" => true, "message" => "เปลี่ยนรหัสผ่านแล้ว เก็บรหัสกู้คืนชุดใหม่", "recovery_code" => $code]);
