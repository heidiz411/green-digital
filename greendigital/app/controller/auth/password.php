<?php
if (!password_verify($_POST["old_password"] ?? "", $u["password"])) {
    fail("รหัสผ่านเดิมไม่ถูกต้อง");
}
Store::save(
    "users",
    [
        "password" => password_hash(passwordInput("new_password"), PASSWORD_DEFAULT),
        "session_version" => $u["session_version"] + 1,
    ],
    $u["id"],
);
$_SESSION["version"] = $u["session_version"] + 1;
$this->ok();
