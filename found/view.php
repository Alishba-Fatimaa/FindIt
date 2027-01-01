<?php
require __DIR__ . "/../config/database.php";

$stmt = $pdo->prepare(
    "SELECT item_name, category, description, location, date_found, photo
     FROM found_items WHERE id = ? AND status = 'active'"
);
$stmt->execute([(int) ($_GET["id"] ?? 0)]);
$item = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Details - FindIt</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/forms.css">
</head>
<body>
    <main class="form-box">
        <?php if (!$item): ?>
            <h1>Item not found</h1>
        <?php else: ?>
            <img src="../uploads/found/<?= htmlspecialchars($item["photo"]) ?>" alt="Item photo"
                 style="width:100%; border-radius:10px">
            <h1><?= htmlspecialchars($item["item_name"]) ?></h1>
            <p class="category"><?= htmlspecialchars($item["category"]) ?></p>
            <p><?= nl2br(htmlspecialchars($item["description"])) ?></p>
            <p>📍 <?= htmlspecialchars($item["location"]) ?></p>
            <p>Found on <?= date("d M Y", strtotime($item["date_found"])) ?></p>
        <?php endif; ?>
        <p><a href="list.php" class="btn">Back to list</a></p>
    </main>
</body>
</html>