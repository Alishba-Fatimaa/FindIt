<?php
require __DIR__ . "/../includes/auth_check.php";
require __DIR__ . "/../config/database.php";
date_default_timezone_set("Asia/Karachi");

$categories = ["Electronics", "Accessories", "Documents", "Bags", "Clothing", "Books", "Keys", "Other"];
$errors = [];
$data = ["item_name" => "", "category" => "", "description" => "",
         "location" => "", "date_lost" => "", "private_details" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($data as $key => $value) {
        $data[$key] = trim($_POST[$key] ?? "");
    }

    // 1. Validate the text fields
    if (!hash_equals($_SESSION["token"], $_POST["token"] ?? "")) $errors[] = "Session expired. Try again.";
    if ($data["item_name"] === "" || strlen($data["item_name"]) > 100) $errors[] = "Enter an item name (up to 100 characters).";
    if (!in_array($data["category"], $categories)) $errors[] = "Choose a category.";
    if ($data["description"] === "") $errors[] = "Add a description.";
    if ($data["location"] === "" || strlen($data["location"]) > 150) $errors[] = "Enter a location (up to 150 characters).";
    $date = DateTime::createFromFormat("Y-m-d", $data["date_lost"]);
    if (!$date || $date->format("Y-m-d") !== $data["date_lost"] || $data["date_lost"] > date("Y-m-d")) {
        $errors[] = "Enter a valid date that is not in the future.";
    }

    // 2. Check the photo, if one was chosen
    $photo = null;
    $file = $_FILES["photo"] ?? null;
    $extension = "";
    if ($file && $file["error"] !== UPLOAD_ERR_NO_FILE) {
        $types = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];
        if ($file["error"] !== UPLOAD_ERR_OK || $file["size"] > 2 * 1024 * 1024) {
            $errors[] = "Photo upload failed. Maximum size is 2 MB.";
        } else {
            $type = mime_content_type($file["tmp_name"]);
            if (isset($types[$type])) {
                $extension = $types[$type];
            } else {
                $errors[] = "Photo must be JPG, PNG or WEBP.";
            }
        }
    }

    // 3. Save the photo and the report
    if (!$errors && $extension) {
        $photo = bin2hex(random_bytes(16)) . "." . $extension;
        if (!move_uploaded_file($file["tmp_name"], __DIR__ . "/../uploads/lost/" . $photo)) {
            $errors[] = "Could not save the photo.";
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            "INSERT INTO lost_items (user_id, item_name, category, description, location, date_lost, photo, private_details)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$_SESSION["user_id"], $data["item_name"], $data["category"], $data["description"],
                        $data["location"], $data["date_lost"], $photo, $data["private_details"]]);
        header("Location: ../dashboard/index.php");
        exit;
    }
}

function old($data, $key) {
    return htmlspecialchars($data[$key]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Lost Item - FindIt</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/forms.css">
</head>
<body>
    <main class="form-box">
        <a href="../dashboard/index.php" class="logo">Find<span>It</span></a>
        <h1>Report Lost Item</h1>

        <?php foreach ($errors as $error): ?>
            <p class="error"><?= $error ?></p>
        <?php endforeach; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
            <input type="text" name="item_name" placeholder="Item name" value="<?= old($data, "item_name") ?>" required>
            <select name="category" required>
                <option value="">Choose category</option>
                <?php foreach ($categories as $category): ?>
                    <option <?= $data["category"] === $category ? "selected" : "" ?>><?= $category ?></option>
                <?php endforeach; ?>
            </select>
            <textarea name="description" placeholder="Description" required><?= old($data, "description") ?></textarea>
            <input type="text" name="location" placeholder="Where did you lose it?" value="<?= old($data, "location") ?>" required>
            <input type="date" name="date_lost" max="<?= date("Y-m-d") ?>" value="<?= old($data, "date_lost") ?>" required>
            <textarea name="private_details" placeholder="Private identifying details (not shown publicly)"><?= old($data, "private_details") ?></textarea>
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
            <button type="submit" class="btn">Submit Report</button>
        </form>
    </main>
</body>
</html>