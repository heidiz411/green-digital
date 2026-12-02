<?php
$email = emailInput();
$pwd = passwordInput();
if ($pwd !== ($_POST["password_confirm"] ?? "")) {
    fail("ยืนยันรหัสผ่านไม่ตรงกัน");
}
if (Store::one("SELECT id FROM users WHERE email=?", [$email])) {
    fail("อีเมลนี้ถูกใช้แล้ว", 409);
}
$code = bin2hex(random_bytes(12));
Store::save("users", [
    "email" => $email,
    "password" => password_hash($pwd, PASSWORD_DEFAULT),
    "full_name" => textInput("full_name", 120),
    "recovery_hash" => password_hash($code, PASSWORD_DEFAULT),
    "created_at" => date("Y-m-d H:i:s"),
]);
jsonOut(["success" => true, "message" => "สมัครสำเร็จ เก็บรหัสกู้คืนไว้ในที่ปลอดภัย", "recovery_code" => $code]);
