<?php
require_once __DIR__ . '/config/config.php';
session_start();

if (!isset($_SESSION['user_id'], $_SESSION['role'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $userId = $_SESSION['user_id'];
    $role   = $_SESSION['role'];

    if ($role === 'admin') {
        $stmt = $conn->prepare("UPDATE admins SET terms_accepted=1 WHERE id=?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        header("Location: admin/admin_dashboard.php");
        exit;
    }

    if ($role === 'client') {
        $stmt = $conn->prepare("UPDATE clients SET terms_accepted=1 WHERE id=?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        header("Location: client/client_dashboard.php");
        exit;
    }

    if ($role === 'rider') {
        $stmt = $conn->prepare("UPDATE riders SET terms_accepted=1 WHERE id=?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        header("Location: rider/rider_dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Terms & Conditions</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
  <h2>Terms & Conditions</h2>

  <p>By using HITTA, you agree to comply with our service rules...</p>

  <form method="POST">
    <button class="btn btn-primary">
      I Accept the Terms & Conditions
    </button>
  </form>
</div>

</body>
</html>
