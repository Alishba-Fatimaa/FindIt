<?php
session_start();
require __DIR__ . "/../config/database.php";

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
