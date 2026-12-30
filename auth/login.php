<?php
session_start();
require __DIR__ . "/../config/database.php";

if (empty($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(32));
}

$error = "";
$email = "";

