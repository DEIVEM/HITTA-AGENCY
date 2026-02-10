<?php
session_start();
require_once __DIR__ . '/config/config.php';

/* =========================
   COLLECT INPUT
========================= */
$role     = $_POST['role'] ?? '';
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$role || !$email || !$password) {
    die("All fields are required.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address.");
}

/* =========================
   ADMIN LOGIN
========================= */
if ($role === 'admin') {

    $stmt = $conn->prepare("SELECT id, full_name, password FROM admin WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if (!$admin || !password_verify($password, $admin['password'])) {
        die("Invalid admin credentials.");
    }

    $_SESSION['user_id'] = $admin['id'];
    $_SESSION['name']    = $admin['full_name'];
    $_SESSION['role']    = 'admin';

    header("Location: admin/admin_dashboard.php");
    exit;
}

/* =========================
   CLIENT LOGIN
========================= */
if ($role === 'client') {

    $stmt = $conn->prepare("
        SELECT id, full_name, password, terms_accepted
        FROM clients WHERE email=? LIMIT 1
    ");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $client = $stmt->get_result()->fetch_assoc();

    if (!$client || !password_verify($password, $client['password'])) {
        die("Invalid client credentials.");
    }

    if ((int)$client['terms_accepted'] !== 1) {
        die("You must accept the Terms & Conditions to continue.");
    }

    $_SESSION['user_id'] = $client['id'];
    $_SESSION['name']    = $client['full_name'];
    $_SESSION['role']    = 'client';

    header("Location: client/client_dashboard.php");
    exit;
}

/* =========================
   RIDER LOGIN
========================= */
if ($role === 'rider') {

    $stmt = $conn->prepare("
        SELECT id, full_name, password, status, terms_accepted
        FROM riders WHERE email=? LIMIT 1
    ");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $rider = $stmt->get_result()->fetch_assoc();

    if (!$rider || !password_verify($password, $rider['password'])) {
        die("Invalid rider credentials.");
    }

    if ($rider['status'] !== 'approved') {
        header("Location: rider/pending_approval.php");
        exit;
    }

    if ((int)$rider['terms_accepted'] !== 1) {
        die("You must accept the Terms & Conditions to continue.");
    }

    $_SESSION['user_id'] = $rider['id'];
    $_SESSION['name']    = $rider['full_name'];
    $_SESSION['role']    = 'rider';

    header("Location: rider/rider_dashboard.php");
    exit;
}

die("Invalid login role.");
