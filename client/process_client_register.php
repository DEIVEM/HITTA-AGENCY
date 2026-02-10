<?php
require_once __DIR__ . '/../config/config.php';
session_start();

/* =========================
   ONLY POST REQUESTS
========================= */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: client_register.php");
    exit;
}

/* =========================
   TERMS CHECK
========================= */
if (!isset($_POST['terms'])) {
    die("You must agree to the Terms and Conditions.");
}

/* =========================
   COLLECT & VALIDATE INPUT
========================= */
$full_name            = trim($_POST['full_name'] ?? '');
$email                = trim($_POST['email'] ?? '');
$phone                = trim($_POST['phone'] ?? '');
$residence            = trim($_POST['residence'] ?? '');
$business_address     = trim($_POST['business_address'] ?? '');
$business_description = trim($_POST['business_description'] ?? '');
$password             = $_POST['password'] ?? '';

if (
    !$full_name || !$email || !$phone ||
    !$residence || !$business_address ||
    !$business_description || !$password
) {
    die("All fields are required.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address.");
}

if (strlen($password) < 8) {
    die("Password must be at least 8 characters.");
}

/* =========================
   CHECK DUPLICATE EMAIL
========================= */
$stmt = $conn->prepare("SELECT id FROM clients WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    die("Email already registered. Please login.");
}

/* =========================
   INSERT CLIENT
========================= */
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("
    INSERT INTO clients (
        full_name,
        email,
        phone,
        residence,
        business_address,
        business_description,
        password,
        terms_accepted,
        terms_accepted_at
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, 1, NOW())
");

$stmt->bind_param(
    "sssssss",
    $full_name,
    $email,
    $phone,
    $residence,
    $business_address,
    $business_description,
    $hashed_password
);

if (!$stmt->execute()) {
    die("Registration failed. Please try again.");
}

/* =========================
   AUTO LOGIN CLIENT
========================= */
$client_id = $stmt->insert_id;

$_SESSION['user_id'] = $client_id;
$_SESSION['name']    = $full_name;
$_SESSION['role']    = 'client';

/* =========================
   REDIRECT TO DASHBOARD
========================= */
header("Location: client_dashboard.php");
exit;
