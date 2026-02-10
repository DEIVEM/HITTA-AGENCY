<?php
session_start();
require_once __DIR__ . '/../config/config.php';

$full_name = trim($_POST['full_name'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = $_POST['password'] ?? '';

if (!$full_name || !$email || !$password) {
    die("All fields required");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email");
}

$hash = password_hash($password, PASSWORD_DEFAULT);

/* prevent duplicate admin */
$check = $conn->prepare("SELECT id FROM admin WHERE email=?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    die("Admin already exists");
}

/* insert admin */
$stmt = $conn->prepare("
    INSERT INTO admin (full_name, email, password)
    VALUES (?, ?, ?)
");
$stmt->bind_param("sss", $full_name, $email, $hash);
$stmt->execute();

/* ✅ AUTO LOGIN ADMIN */
$_SESSION['user_id'] = $conn->insert_id;
$_SESSION['name']    = $full_name;
$_SESSION['role']    = 'admin';

header("Location: admin_dashboard.php");
exit;
