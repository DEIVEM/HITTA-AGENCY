<?php
require '../config/config.php';
session_start();

$role = $_POST['role'];
$email = $_POST['email'];
$password = $_POST['password'];

switch ($role) {
  case 'admin':
    $table = 'admins';
    $redirect = '../admin/admin_dashboard.php';
    break;
  case 'client':
    $table = 'clients';
    $redirect = '../client/client_dashboard.php';
    break;
  case 'rider':
    $table = 'riders';
    $redirect = '../rider/rider_dashboard.php';
    break;
  default:
    die("Invalid role");
}

$stmt = $conn->prepare("SELECT id, password, status FROM $table WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($admin['terms_accepted'] == 0) {
    header("Location: /HITTAPROJECT/admin/accept_terms.php");
    exit;
}


if (!$user || !password_verify($password, $user['password'])) {
    die("Invalid credentials");
}

if ($role === 'rider' && $user['status'] !== 'approved') {
    die("Awaiting admin approval");
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $role;

header("Location: $redirect");
exit;
