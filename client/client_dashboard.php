<?php
require_once __DIR__ . '/../config/config.php';
session_start();

/* ======================
   AUTH CHECK
====================== */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    header("Location: ../index.php");
    exit;
}

$client_id = $_SESSION['user_id'];

/* ======================
   TERMS CHECK
====================== */
$stmt = $conn->prepare("
    SELECT terms_accepted
    FROM clients
    WHERE id = ?
");
$stmt->bind_param("i", $client_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ((int)$user['terms_accepted'] === 0) {
    header("Location: /HITTAPROJECT/terms.php");
    exit;
}

/* CURRENT PAGE */
$page = $_GET['page'] ?? 'request';

/* ======================
   CREATE TRIP
====================== */
if (isset($_POST['request_trip'])) {

    $stmt = $conn->prepare("
        INSERT INTO trips 
        (client_id, item_description, pickup_address, pickup_room,
         destination_address, dropoff_room, status, payment_status)
        VALUES (?, ?, ?, ?, ?, ?, 'pending', 'unpaid')
    ");

    $stmt->bind_param(
        "isssss",
        $client_id,
        $_POST['item_description'],
        $_POST['pickup_address'],
        $_POST['pickup_room'],
        $_POST['destination_address'],
        $_POST['dropoff_room']
    );

    $stmt->execute();
    header("Location: client_dashboard.php?page=active");
    exit;
}

/* ======================
   FETCH CLIENT TRIPS
====================== */
$stmt = $conn->prepare("
    SELECT *
    FROM trips
    WHERE client_id = ?
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $client_id);
$stmt->execute();
$trips = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>Client Dashboard</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
nav {
    background:#222;
    padding:10px;
}
nav a {
    color:#fff;
    margin-right:20px;
    text-decoration:none;
    font-weight:bold;
}
nav a.active {
    color:#4CAF50;
}
.card {
    border:1px solid #ccc;
    padding:15px;
    margin-bottom:15px;
}
textarea, input {
    width:100%;
    padding:8px;
    margin-bottom:10px;
}
button {
    padding:8px 15px;
}
.pay-btn {
    background:#4CAF50;
    color:#fff;
    border:none;
    cursor:pointer;
}
.badge {
    padding:4px 8px;
    font-size:12px;
    border-radius:4px;
}
.badge.unpaid { background:#f44336; color:#fff; }
.badge.paid { background:#4CAF50; color:#fff; }
</style>
</head>
<body>

<?php include '../partials/header.php'; ?>

<!-- ================= NAVBAR ================= -->
<nav>
  <a href="?page=request" class="<?= $page=='request'?'active':'' ?>">Request Rider</a>
  <a href="?page=active" class="<?= $page=='active'?'active':'' ?>">My Trips</a>
</nav>

<h1>Client Dashboard</h1>

<!-- ================= REQUEST RIDER ================= -->
<?php if ($page === 'request'): ?>
<h2>Request a Rider</h2>

<form method="POST">
<textarea name="item_description" placeholder="Describe the product" required></textarea>

<input name="pickup_address" placeholder="Pickup building / location" required>
<input name="pickup_room" placeholder="Pickup room / description" required>

<input name="destination_address" placeholder="Destination building / location" required>
<input name="dropoff_room" placeholder="Destination room / description" required>

<button name="request_trip">Request Rider</button>
</form>
<?php endif; ?>

<!-- ================= TRIPS ================= -->
<?php if ($page === 'active'): ?>
<h2>My Trips</h2>

<?php if ($trips->num_rows === 0): ?>
<p>No trips found.</p>
<?php endif; ?>

<?php while ($t = $trips->fetch_assoc()): ?>
<div class="card">

<b>Status:</b> <?= strtoupper($t['status']) ?><br>
<b>Payment:</b>
<span class="badge <?= $t['payment_status'] ?>">
<?= strtoupper($t['payment_status']) ?>
</span><br><br>

<b>Item:</b><br>
<?= nl2br(htmlspecialchars($t['item_description'])) ?><br><br>

<b>Pickup:</b><br>
<?= htmlspecialchars($t['pickup_address']) ?>
(<?= htmlspecialchars($t['pickup_room']) ?>)<br><br>

<b>Destination:</b><br>
<?= htmlspecialchars($t['destination_address']) ?>
(<?= htmlspecialchars($t['dropoff_room']) ?>)<br><br>

<?php if ($t['status'] !== 'pending'): ?>
<a target="_blank"
href="https://www.google.com/maps/dir/?api=1
&origin=<?= urlencode($t['pickup_address']) ?>
&destination=<?= urlencode($t['destination_address']) ?>">
📍 Track Rider
</a><br><br>
<?php endif; ?>

<!-- ✅ PAY BUTTON (HERE ONLY) -->
<?php if ($t['status'] === 'completed' && $t['payment_status'] === 'unpaid'): ?>
<form method="POST" action="pay.php">
    <input type="hidden" name="trip_id" value="<?= $t['id'] ?>">
    <button class="pay-btn">Pay Now</button>
</form>
<?php endif; ?>

</div>
<?php endwhile; ?>
<?php endif; ?>

</body>
</html>
