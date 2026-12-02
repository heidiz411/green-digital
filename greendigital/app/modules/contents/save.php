<?php
$start = $this->datetime("publish_at");
$end = $this->datetime("expire_at");
if ($start && $end && $start >= $end) {
    fail("วันปิดต้องหลังวันเปิด");
}
$d = [
    "title" => textInput("title", 200),
    "body" => textInput("body", 10000),
    "publish_at" => $start,
    "expire_at" => $end,
    "active" => (int) ($_POST["active"] ?? 0) === 1 ? 1 : 0,
];
if (!$id) {
    $d["created_at"] = date("Y-m-d H:i:s");
}
