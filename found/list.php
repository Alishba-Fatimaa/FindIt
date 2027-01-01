<?php
require __DIR__ . "/../config/database.php";

$categories = ["Electronics", "Accessories", "Documents", "Bags", "Clothing", "Books", "Keys", "Other"];
$keyword  = trim((string) filter_input(INPUT_GET, "keyword"));
$category = trim((string) filter_input(INPUT_GET, "category"));
$location = trim((string) filter_input(INPUT_GET, "location"));

// Build the query from whichever filters are filled in
$sql = "SELECT id, item_name, category, description, location, date_found, photo
        FROM found_items WHERE status = 'active'";
$params = [];
