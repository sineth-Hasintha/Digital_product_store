<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../src/config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (empty($name) || empty($email) || empty($password)) {
        $_SESSION['error'] = 'All fields are required';
        header('Location: index.php?page=signup');
        exit;
    }

    try {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $_SESSION['error'] = 'Email already registered';
            header('Location: index.php?page=signup');
            exit;
        }

        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $hashed_password]);

        $_SESSION['success'] = 'Account created successfully. Please login.';
        header('Location: index.php?page=login');
        exit;
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Signup failed: ' . $e->getMessage();
        header('Location: index.php?page=signup');
        exit;
    }
} else {
    header('Location: index.php?page=signup');
    exit;
}
?>