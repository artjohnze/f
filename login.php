<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? '';
    $password = $_POST["password"] ?? '';

    if (empty($username) || empty($password)) {
        echo "All fields required!";
        exit;
    }

    // Secure password check (using MD5 for demo — use password_hash in real apps)
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->execute([$username, md5($password)]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo " Login Successful! Welcome, " . htmlspecialchars($user["username"]);
    } else {
        echo " Invalid username or password!";
    }
}
?>
