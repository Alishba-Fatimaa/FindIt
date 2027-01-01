<?php
session_start();
require __DIR__ . "/../config/database.php";

// Already logged in? Go straight to the dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: ../dashboard/index.php");
    exit;
}

if (empty($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(32));
}

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!hash_equals($_SESSION["token"], $_POST["token"] ?? "")) {
        $error = "Session expired. Please try again.";
    } else {
        $stmt = $pdo->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true); // new session ID after login
            $_SESSION["user_id"]   = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            header("Location: login.php");
            exit;
        }
        $error = "Wrong email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FindIt</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/forms.css">
</head>
<body>
    <main class="form-box">
        <a href="../index.php" class="logo">Find<span>It</span></a>

        <?php if (isset($_SESSION["user_id"])): ?>
            <h1>Welcome, <?= htmlspecialchars($_SESSION["user_name"]) ?>!</h1>
            <form method="POST" action="logout.php">
                <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
                <button type="submit" class="btn">Logout</button>
            </form>
        <?php else: ?>
            <h1>Login</h1>
            <p class="error"><?= htmlspecialchars($error) ?></p>
            <form method="POST">
                <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
                <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($email) ?>" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn">Login</button>
            </form>
            <p>No account? <a href="register.php">Register</a></p>
        <?php endif; ?>
    </main>
</body>
</html>