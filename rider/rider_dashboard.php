<?php
session_start();
require_once __DIR__ . '/../config/config.php';

/* ================= AUTH CHECK ================= */
if (!isset($_SESSION['user_id'], $_SESSION['role']) || $_SESSION['role'] !== 'rider') {
    header("Location: ../index.php");
    exit;
}

$rider_id = $_SESSION['user_id'];

/* ================= STATUS CHECK ================= */
$stmt = $conn->prepare("SELECT status FROM riders WHERE id=?");
$stmt->bind_param("i", $rider_id);
$stmt->execute();
$rider = $stmt->get_result()->fetch_assoc();

if (!$rider) {
    session_destroy();
    header("Location: ../index.php");
    exit;
}

if ($rider['status'] !== 'approved') {
    header("Location: pending_approval.php");
    exit;
}

/* ================= UPDATE TRIP STATUS ================= */
if (isset($_POST['update_status'], $_POST['trip_id'])) {
    $stmt = $conn->prepare(
        "UPDATE trips SET status=? WHERE id=? AND rider_id=?"
    );
    $stmt->bind_param("sii", $_POST['update_status'], $_POST['trip_id'], $rider_id);
    $stmt->execute();
}

/* ================= FETCH TRIPS ================= */
$stmt = $conn->prepare("
    SELECT t.*, c.full_name AS client_name, c.phone AS client_phone
    FROM trips t
    JOIN clients c ON c.id = t.client_id
    WHERE t.rider_id = ?
      AND t.status NOT IN ('completed','cancelled')
    ORDER BY t.created_at DESC
");
$stmt->bind_param("i", $rider_id);
$stmt->execute();
$trips = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>Rider Dashboard</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<?php include '../partials/header.php'; ?>

<h2>My Active Trips</h2>

<?php if ($trips->num_rows === 0): ?>
<p>No active trips assigned.</p>
<?php endif; ?>

<?php while ($t = $trips->fetch_assoc()): ?>
<div class="card">
    <b>Client:</b> <?= htmlspecialchars($t['client_name']) ?><br>
    <b>Phone:</b> <?= htmlspecialchars($t['client_phone']) ?><br>
    <b>Item:</b> <?= nl2br(htmlspecialchars($t['item_description'])) ?><br>
    <b>Status:</b> <?= strtoupper($t['status']) ?><br><br>

    <a target="_blank"
       href="https://www.google.com/maps/dir/?api=1
       &origin=<?= urlencode($t['pickup_address']) ?>
       &destination=<?= urlencode($t['destination_address']) ?>">
       📍 Open in Google Maps
    </a>

    <form method="POST" style="margin-top:10px;">
        <input type="hidden" name="trip_id" value="<?= $t['id'] ?>">

        <?php if ($t['status'] === 'assigned'): ?>
            <button name="update_status" value="accepted">Accept</button>
        <?php elseif ($t['status'] === 'accepted'): ?>
            <button name="update_status" value="picked_up">Picked Up</button>
        <?php elseif ($t['status'] === 'picked_up'): ?>
            <button name="update_status" value="in_transit">Start Trip</button>
        <?php elseif ($t['status'] === 'in_transit'): ?>
            <button name="update_status" value="completed">Complete</button>
        <?php endif; ?>
    </form>
</div>
<?php endwhile; ?>

</body>
</html>
