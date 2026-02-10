<?php
require_once __DIR__ . '/../config/config.php';
session_start();

/* ================= AUTH CHECKS ================= */

/* 1. Must be logged in */
if (!isset($_SESSION['user_id'], $_SESSION['role'])) {
    header("Location: ../index.php");
    exit;
}

/* 2. Must be admin */
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

/* ================= PAGE CONTROL ================= */

$page = $_GET['page'] ?? 'active_trips';

/* ================= ACTIONS ================= */

if (isset($_POST['rider_action'], $_POST['rider_id'])) {
    $stmt = $conn->prepare("UPDATE riders SET status=? WHERE id=?");
    $stmt->bind_param("si", $_POST['rider_action'], $_POST['rider_id']);
    $stmt->execute();
}

if (isset($_POST['assign_trip'], $_POST['trip_id'], $_POST['rider_id'])) {
    $stmt = $conn->prepare(
        "UPDATE trips SET rider_id=?, status='assigned' WHERE id=?"
    );
    $stmt->bind_param("ii", $_POST['rider_id'], $_POST['trip_id']);
    $stmt->execute();
}

if (isset($_POST['cancel_trip'], $_POST['trip_id'])) {
    $stmt = $conn->prepare(
        "UPDATE trips SET status='cancelled' WHERE id=?"
    );
    $stmt->bind_param("i", $_POST['trip_id']);
    $stmt->execute();
}

/* ================= DATA ================= */

$riders  = $conn->query("SELECT * FROM riders ORDER BY id DESC");
$clients = $conn->query("SELECT * FROM clients ORDER BY id DESC");

$approvedRiders = $conn->query(
    "SELECT id, full_name FROM riders WHERE status='approved'"
)->fetch_all(MYSQLI_ASSOC);

$activeTrips = $conn->query("
    SELECT t.*, 
           c.full_name AS client_name, 
           c.phone AS client_phone, 
           r.full_name AS rider_name
    FROM trips t
    JOIN clients c ON c.id = t.client_id
    LEFT JOIN riders r ON r.id = t.rider_id
    WHERE t.status NOT IN ('completed','cancelled')
    ORDER BY t.created_at DESC
");

$history = $conn->query("
    SELECT t.*, 
           c.full_name AS client_name, 
           r.full_name AS rider_name
    FROM trips t
    JOIN clients c ON c.id = t.client_id
    LEFT JOIN riders r ON r.id = t.rider_id
    WHERE t.status IN ('completed','cancelled')
    ORDER BY t.created_at DESC
");

$uploadsPath = "../uploads/riders/";
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
nav { background:#222; padding:10px; }
nav a { color:#fff; margin-right:20px; text-decoration:none; }
nav a.active { color:#4CAF50; font-weight:bold; }
.card { border:1px solid #ccc; padding:15px; margin-bottom:15px; }
.docs a { display:block; margin:4px 0; }
</style>
</head>
<body>

<?php include '../partials/header.php'; ?>

<nav>
  <a href="?page=riders" class="<?= $page==='riders'?'active':'' ?>">Riders</a>
  <a href="?page=clients" class="<?= $page==='clients'?'active':'' ?>">Clients</a>
  <a href="?page=active_trips" class="<?= $page==='active_trips'?'active':'' ?>">Active Trips</a>
  <a href="?page=history" class="<?= $page==='history'?'active':'' ?>">History</a>
</nav>

<h1>Admin Dashboard</h1>

<!-- ================= RIDERS ================= -->
<?php if ($page === 'riders'): ?>
<h2>Registered Riders</h2>

<?php while ($r = $riders->fetch_assoc()): ?>
<div class="card">
<b><?= htmlspecialchars($r['full_name']) ?></b><br>
<?= htmlspecialchars($r['email']) ?> | <?= htmlspecialchars($r['phone']) ?><br>
<b>Status:</b> <?= strtoupper($r['status']) ?><br>

<hr>

<h4>📂 Uploaded Documents</h4>
<div class="docs">
<?php if ($r['id_doc']): ?>
<a target="_blank" href="<?= $uploadsPath . $r['id_doc'] ?>">🆔 ID Document</a>
<?php endif; ?>

<?php if ($r['passport_photo']): ?>
<a target="_blank" href="<?= $uploadsPath . $r['passport_photo'] ?>">📸 Passport Photo</a>
<?php endif; ?>

<?php if ($r['driving_license']): ?>
<a target="_blank" href="<?= $uploadsPath . $r['driving_license'] ?>">🚗 Driving License</a>
<?php endif; ?>

<?php if ($r['cv']): ?>
<a target="_blank" href="<?= $uploadsPath . $r['cv'] ?>">📄 Curriculum Vitae</a>
<?php endif; ?>

<?php if ($r['good_conduct']): ?>
<a target="_blank" href="<?= $uploadsPath . $r['good_conduct'] ?>">✅ Certificate of Good Conduct</a>
<?php endif; ?>
</div>

<?php if ($r['status'] === 'pending'): ?>
<hr>
<form method="POST">
<input type="hidden" name="rider_id" value="<?= $r['id'] ?>">
<button name="rider_action" value="approved">Approve</button>
<button name="rider_action" value="rejected" style="color:red;">Reject</button>
</form>
<?php endif; ?>

</div>
<?php endwhile; ?>
<?php endif; ?>

<!-- ================= CLIENTS ================= -->
<?php if ($page === 'clients'): ?>
<h2>Registered Clients</h2>
<?php while ($c = $clients->fetch_assoc()): ?>
<div class="card">
<b><?= htmlspecialchars($c['full_name']) ?></b><br>
<?= htmlspecialchars($c['email']) ?> | <?= htmlspecialchars($c['phone']) ?>
</div>
<?php endwhile; ?>
<?php endif; ?>

<!-- ================= ACTIVE TRIPS ================= -->
<?php if ($page === 'active_trips'): ?>
<h2>Active Trips</h2>
<?php while ($t = $activeTrips->fetch_assoc()): ?>
<div class="card">
<b>Client:</b> <?= htmlspecialchars($t['client_name']) ?><br>
<b>Item:</b> <?= nl2br(htmlspecialchars($t['item_description'])) ?><br>
<b>Pickup:</b> <?= htmlspecialchars($t['pickup_address']) ?><br>
<b>Destination:</b> <?= htmlspecialchars($t['destination_address']) ?><br>
<b>Status:</b> <?= strtoupper($t['status']) ?><br>

<?php if ($t['status'] === 'pending'): ?>
<form method="POST">
<input type="hidden" name="trip_id" value="<?= $t['id'] ?>">
<select name="rider_id" required>
<?php foreach ($approvedRiders as $r): ?>
<option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['full_name']) ?></option>
<?php endforeach; ?>
</select>
<button name="assign_trip">Assign</button>
</form>
<?php endif; ?>

<?php if (!empty($t['rider_name'])): ?>
<b>Rider:</b> <?= htmlspecialchars($t['rider_name']) ?><br>
<a target="_blank"
href="https://www.google.com/maps/dir/?api=1&origin=<?= urlencode($t['pickup_address']) ?>&destination=<?= urlencode($t['destination_address']) ?>">
📍 Track Rider
</a>
<?php endif; ?>

<form method="POST">
<input type="hidden" name="trip_id" value="<?= $t['id'] ?>">
<button name="cancel_trip" style="color:red;">Cancel</button>
</form>
</div>
<?php endwhile; ?>
<?php endif; ?>

<!-- ================= HISTORY ================= -->
<?php if ($page === 'history'): ?>
<h2>Trip History</h2>
<?php while ($t = $history->fetch_assoc()): ?>
<div class="card">
<b>Client:</b> <?= htmlspecialchars($t['client_name']) ?><br>
<b>Status:</b> <?= strtoupper($t['status']) ?><br>
<b>Rider:</b> <?= htmlspecialchars($t['rider_name'] ?? 'N/A') ?>
</div>
<?php endwhile; ?>
<?php endif; ?>

</body>
</html>
