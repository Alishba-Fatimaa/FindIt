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

if ($keyword !== "") {
    $sql .= " AND (item_name LIKE ? OR description LIKE ?)";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}
if ($category !== "") {
    $sql .= " AND category = ?";
    $params[] = $category;
}
if ($location !== "") {
    $sql .= " AND location LIKE ?";
    $params[] = "%$location%";
}

$stmt = $pdo->prepare($sql . " ORDER BY created_at DESC");
$stmt->execute($params);
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Found Items - FindIt</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <a href="../index.php" class="logo">Find<span>It</span></a>
        <a href="../dashboard/index.php" class="btn">Dashboard</a>
    </header>

    <section class="section">
        <h2>Found Items</h2>
        <form class="search-bar" method="GET" style="margin-bottom: 2rem">
            <input type="text" name="keyword" placeholder="Name or keyword" value="<?= htmlspecialchars($keyword) ?>">
            <select name="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $option): ?>
                    <option <?= $category === $option ? "selected" : "" ?>><?= $option ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="location" placeholder="Location" value="<?= htmlspecialchars($location) ?>">
            <button type="submit" class="btn">Search</button>
        </form>

        <?php if (!$items): ?>
            <p style="text-align:center">No items found.</p>
        <?php endif; ?>

        <div class="card-grid">
            <?php foreach ($items as $item): ?>
                <article class="card">
                    <img src="../uploads/found/<?= htmlspecialchars($item["photo"]) ?>" alt="Item photo"
                         style="width:100%; height:180px; object-fit:cover; border-radius:10px">
                    <h3><?= htmlspecialchars($item["item_name"]) ?></h3>
                    <p class="category"><?= htmlspecialchars($item["category"]) ?></p>
                    <p><?= htmlspecialchars(substr($item["description"], 0, 80)) ?></p>
                    <p>📍 <?= htmlspecialchars($item["location"]) ?> · <?= date("d M Y", strtotime($item["date_found"])) ?></p>
                    <a href="view.php?id=<?= $item["id"] ?>" class="btn">View Details</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</body>
</html>