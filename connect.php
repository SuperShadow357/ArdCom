<?php
ini_set('display_errors',1);
error_reporting(E_ALL);
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=home');
    exit;
}

include 'config.php';

function renderMessage($msg, $type = 'error') {
    $class = $type === 'success' ? 'auth-success' : 'auth-error';
    echo "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n<meta charset=\"utf-8\">\n<title>ArdCom</title>\n<link rel=\"stylesheet\" href=\"css/style.css\">\n</head>\n<body class=\"auth-page\">\n";
    echo "<div class=\"auth-container\"><div class=\"$class\">$msg</div>";
    echo "<p><a href=\"index.php?page=login\">Back to login</a></p>";
    echo "</div>\n</body>\n</html>";
    exit;
}

$conn->query("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($dbname);

$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$conn->query("CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10, 2) NOT NULL,
    items JSON NOT NULL,
    status VARCHAR(50) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$name = trim(
    $_POST['name'] ?? ''
);
$email = trim(
    $_POST['email'] ?? ''
);
$password = $_POST['password'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($email === '' || $password === '') {
        renderMessage('Please fill in all required fields.');
    }

    if ($name !== '') {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s',$email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->close();
            renderMessage('An account with that email already exists.');
        }
        $stmt->close();

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');
        $stmt->bind_param('sss',$name,$email,$hash);
        if (!$stmt->execute()) {
            renderMessage('Server error, please try again later.');
        }
        $stmt->close();
        renderMessage('Account created! You may now log in.', 'success');
    } else {
        $stmt = $conn->prepare('SELECT id,name,password FROM users WHERE email = ?');
        if (!$stmt) {
            renderMessage('Server error, please try again later.');
        }
        $stmt->bind_param('s',$email);
        $stmt->execute();
        $stmt->bind_result($id, $dbName, $dbHash);
        $userFound = false;
        $dbHash = '';
        if ($stmt->fetch()) {
            $userFound = true;
        }
        $stmt->close();

        if ($userFound && password_verify($password, $dbHash)) {
            $_SESSION['user'] = ['name'=>$dbName,'email'=>$email];
            header('Location: index.php?page=home');
            exit;
        }
        renderMessage('Invalid email or password.');
    }
}

header('Location: index.php?page=home');
exit;
