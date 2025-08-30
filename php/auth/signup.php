<?php
require_once '../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phoneno']);

    // Input validation
    if (empty($username) || empty($password) || empty($email) || empty($phone)) {
        header("Location: ../../sign_up.php?error=emptyfields");
        exit();
    }

    // Check existing user
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    if ($stmt->rowCount() > 0) {
        header("Location: ../../sign_up.php?error=usertaken");
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    try {
        $stmt = $conn->prepare("INSERT INTO users (username, password, email, phone) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $hashed_password, $email, $phone]);
        header("Location: ../../sign_in.php?signup=success");
        exit();
    } catch(PDOException $e) {
        header("Location: ../../sign_up.php?error=dberror");
        exit();
    }
}
?>