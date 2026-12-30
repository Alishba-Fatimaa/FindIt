<?php
session_start();
require __DIR__ . "/../config/database.php";

// Secret token so other websites can't submit this form
if (empty($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(32));
}

$errors = [];
$success = false;
$name = $email = $phone = "";
