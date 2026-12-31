<?php
require __DIR__ . "/../includes/auth_check.php";
require __DIR__ . "/../config/database.php";

$userId = $_SESSION["user_id"];

// Counts for the summary cards
$queries = [
    "My Lost Reports"      => "SELECT COUNT(*) FROM lost_items WHERE user_id = ?",
    "My Found Reports"     => "SELECT COUNT(*) FROM found_items WHERE user_id = ?",
    "My Pending Claims"    => "SELECT COUNT(*) FROM claims WHERE claimant_id = ? AND status = 'pending'",
    "Unread Notifications" => "SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0",
];

$counts = [];
foreach ($queries as $label => $sql) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    $counts[$label] = $stmt->fetchColumn();
}

// Five newest reports from both tables
$stmt = $pdo->prepare(
    "SELECT 'Lost' AS type, item_name, location, created_at FROM lost_items WHERE user_id = ?
     UNION ALL
     SELECT 'Found', item_name, location, created_at FROM found_items WHERE user_id = ?
     ORDER BY created_at DESC LIMIT 5"
);
$stmt->execute([$userId, $userId]);
$reports = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FindIt</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <a href="../index.php" class="logo">Find<span>It</span></a>
        <form method="POST" action="../auth/logout.php">
            <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
            <button type="submit" class="btn btn-outline">Logout</button>
        </form>
    </header>

    <section class="section">
        <h2>Welcome, <?= htmlspecialchars($_SESSION["user_name"]) ?>!</h2>
        <div class="card-grid">
            <?php foreach ($counts as $label => $count): ?>
                <div class="card">
                    <h3><?= $count ?></h3>
                    <p><?= $label ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="cta">
        <a href="../lost/report.php" class="btn">Report Lost Item</a>
        <a href="../found/report.php" class="btn">Report Found Item</a>
    </section>

    <section class="section">
        <h2>Recent Reports</h2>
        <?php if (!$reports): ?>
            <p style="text-align:center">You have no reports yet.</p>
        <?php endif; ?>
        <div class="card-grid">
            <?php foreach ($reports as $report): ?>
                <div class="card">
                    <p class="category"><?= $report["type"] ?></p>
                    <h3><?= htmlspecialchars($report["item_name"]) ?></h3>
                    <p>📍 <?= htmlspecialchars($report["location"]) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</body>
</html>