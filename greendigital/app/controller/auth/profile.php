<?php
$d = [
    "full_name" => textInput("full_name", 120),
    "phone" => textInput("phone", 30, false),
    "address" => textInput("address", 1000, false),
];
Store::save("users", $d, $u["id"]);
$this->ok();
