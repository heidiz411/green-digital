<?php
if (!admin($u)) {
    fail("เฉพาะผู้ดูแล", 403);
}
$role = $_POST["role"] ?? "";
if (!in_array($role, ["admin", "staff", "member"], true)) {
    fail("บทบาทไม่ถูกต้อง");
}
$active = (int) ($_POST["active"] ?? 0) === 1 ? 1 : 0;
if ($id === (int) $u["id"] && (!$active || $role !== "admin")) {
    fail("ไม่สามารถระงับหรือลดสิทธิ์ตนเอง");
}
$d = ["email" => emailInput(), "full_name" => textInput("full_name", 120), "role" => $role, "active" => $active];
if ($old) {
    $d["session_version"] =
        $old["session_version"] + ($role !== $old["role"] || $active !== (int) $old["active"] ? 1 : 0);
} else {
    $d["password"] = password_hash(passwordInput(), PASSWORD_DEFAULT);
    $d["recovery_hash"] = password_hash(bin2hex(random_bytes(24)), PASSWORD_DEFAULT);
    $d["created_at"] = date("Y-m-d H:i:s");
}
