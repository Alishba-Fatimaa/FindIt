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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST["name"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $phone    = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm"] ?? "";

    // 1. Validate
    if (!hash_equals($_SESSION["token"], $_POST["token"] ?? "")) {
        $errors[] = "Session expired. Please try again.";
    }
    if ($name === "" || strlen($name) > 100) $errors[] = "Enter your name (up to 100 characters).";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email.";
    if (strlen($phone) > 20) $errors[] = "Phone number is too long.";
    if (strlen($password) < 8) $errors[] = "Password needs at least 8 characters.";
    if ($password !== $confirm) $errors[] = "Passwords do not match.";

    // 2. Is the email already used?
    if (!$errors) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) $errors[] = "This email is already registered.";
    }

    // 3. Save the user
    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone]);
        $success = true;
        $name = $email = $phone = "";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - FindIt</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/forms.css">
</head>
<body>
    <main class="form-box">
        <a href="../index.php" class="logo">Find<span>It</span></a>
        <h1>Create account</h1>

        <?php foreach ($errors as $error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>

        <?php if ($success): ?>
            <p class="success">Account created successfully!</p>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
            <input type="text" name="name" placeholder="Full name" value="<?= htmlspecialchars($name) ?>" required>
            <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($email) ?>" required>
            <input type="text" name="phone" placeholder="Phone (optional)" value="<?= htmlspecialchars($phone) ?>">
            <input type="password" name="password" placeholder="Password (min 8 characters)" minlength="8" required>
            <input type="password" name="confirm" placeholder="Confirm password" required>
            <button type="submit" class="btn">Register</button>
        </form>
    </main>
</body>
</html>