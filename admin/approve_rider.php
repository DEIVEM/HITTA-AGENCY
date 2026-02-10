<?php
require_once __DIR__ . '/../config/config.php';
session_start();

if ($_SESSION['role'] !== 'admin') {
    die("Unauthorized");
}

$id = (int) $_GET['id'];

$conn->query("UPDATE riders SET status='approved' WHERE id=$id");

header("Location: admin_dashboard.php");
exit;
