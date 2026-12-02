<?php
if ($id) {
    $old = $this->record($id, $u);
    if ($old["status"] === "approved") {
        fail("ยกเลิกการตรวจรับก่อนแก้ไข");
    }
}
$type = Store::one("SELECT * FROM types WHERE id=?", [(int) ($_POST["type_id"] ?? 0)]);
$org = (int) ($_POST["org_id"] ?? 0);
if (!$type || !Store::one("SELECT id FROM organizations WHERE id=?", [$org])) {
    fail("เลือกประเภทและองค์กร");
}
$date = $_POST["record_date"] ?? "";
$dt = DateTime::createFromFormat("!Y-m-d", $date);
if (!$dt || $dt->format("Y-m-d") !== $date || $date > date("Y-m-d")) {
    fail("วันที่ไม่ถูกต้องหรือเป็นอนาคต");
}
$d = [
    "user_id" => $old["user_id"] ?? $u["id"],
    "org_id" => $org,
    "type_id" => $type["id"],
    "weight" => positive("weight"),
    "price" => $type["price"],
    "record_date" => $date,
    "note" => textInput("note", 2000, false),
    "status" => "pending",
    "review_note" => "",
    "reviewer_id" => null,
];
if (!$id) {
    $d["created_at"] = date("Y-m-d H:i:s");
}
