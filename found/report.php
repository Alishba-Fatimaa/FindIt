<?php
require __DIR__ . "/../includes/auth_check.php";
require __DIR__ . "/../config/database.php";
date_default_timezone_set("Asia/Karachi");

$categories = ["Electronics", "Accessories", "Documents", "Bags", "Clothing", "Books", "Keys", "Other"];
$errors = [];
$data = ["item_name" => "", "category" => "", "description" => "",
         "location" => "", "date_found" => "", "private_details" => ""];
