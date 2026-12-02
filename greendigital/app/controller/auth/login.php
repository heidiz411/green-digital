<?php
$email = emailInput();
$u = Store::one("SELECT * FROM users WHERE email=?", [$email]);
if (!$u || !$u["active"] || !password_verify($_POST["password"] ?? "", $u["password"])) {
    fail("อีเมลหรือรหัสผ่านไม่ถูกต้อง หรือบัญชีถูกระงับ", 401);
}
session_regenerate_id(true);
$_SESSION["uid"] = $u["id"];
$_SESSION["version"] = $u["session_version"];
$this->ok();
