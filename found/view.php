<?php
require __DIR__ . "/../config/database.php";

$stmt = $pdo->prepare(
    "SELECT item_name, category, description, location, date_found, photo
     FROM found_items WHERE id = ? AND status = 'active'"
);
$stmt->execute([(int) ($_GET["id"] ?? 0)]);
$item = $stmt->fetch();
?>
