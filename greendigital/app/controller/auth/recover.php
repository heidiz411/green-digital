<?php
unset($_SESSION["reset_uid"], $_SESSION["reset_until"], $_SESSION["reset_version"]);
$email = emailInput();
$u = Store::one("SELECT * FROM users WHERE email=?", [$email]);
if (!$u || !$u["active"] || !password_verify($_POST["recovery_code"] ?? "", $u["recovery_hash"])) {
    fail("ข้อมูลกู้คืนไม่ถูกต้อง", 401);
}
$_SESSION["reset_version"] = (int) $u["session_version"];
$_SESSION["reset_uid"] = $u["id"];
$_SESSION["reset_until"] = time() + 300;
session_regenerate_id(true);
$this->ok();
