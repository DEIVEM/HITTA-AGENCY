<?php
session_start();

if (
    !isset($_SESSION['rider_id'], $_SESSION['role'], $_SESSION['status']) ||
    $_SESSION['role'] !== 'rider' ||
    $_SESSION['status'] !== 'pending'
) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Approval Pending | HITTA</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <div class="card text-center">
        <h2>⏳ Approval Pending</h2>
        <p>Your documents are under review.</p>
        <p>You will gain access once approved by admin.</p>

        <a href="../logout.php" class="btn btn-secondary">Logout</a>
    </div>
</div>

</body>
</html>
