<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>HITTA Delivery System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<section class="hero section">
  <div class="hero-content">
    <h1>Smart Delivery Management</h1>
    <p>Fast • Secure • Reliable deliveries for businesses and riders</p>

    <div class="cta-row">

      <a href="/HITTAPROJECT/client/client_register.php" class="btn btn-primary">
        Register as Client
      </a>

      <a href="/HITTAPROJECT/rider/rider_register.php" class="btn btn-primary">
        Register as Rider
      </a>

      <?php if (!isset($_SESSION['role'])): ?>
        <a href="/HITTAPROJECT/admin/admin_register.php" class="btn btn-outline">
          Register as Admin
        </a>

        <button class="btn btn-outline" id="openLoginBtn">Login</button>
      <?php endif; ?>

    </div>
  </div>
</section>

<section class="section">
  <h2>How HITTA Works</h2>

  <div class="grid">
    <div class="card">
      <img src="assets/icons/admin.svg" class="icon">
      <h3>Admin Control</h3>
      <p>Approve riders, assign trips, manage operations.</p>
    </div>

    <div class="card">
      <img src="assets/icons/client.svg" class="icon">
      <h3>Client Requests</h3>
      <p>Request deliveries and track them in real-time.</p>
    </div>

    <div class="card">
      <img src="assets/icons/rider.svg" class="icon">
      <h3>Rider Dashboard</h3>
      <p>Accept trips, navigate routes and complete deliveries.</p>
    </div>
  </div>
</section>

<footer class="footer">
  <p>&copy; <?= date('Y') ?> HITTA Delivery System</p>
</footer>

<div class="modal" id="loginModal">
  <div class="modal-content">
    <span class="close" id="closeLogin">&times;</span>

    <h3>🔐 Login</h3>

    <form method="POST" action="process_login.php">
      <select name="role" required>
        <option value="">Login as</option>
        <option value="admin">Admin</option>
        <option value="client">Client</option>
        <option value="rider">Rider</option>
      </select>

      <input type="email" name="email" placeholder="Email address" required>
      <input type="password" name="password" placeholder="Password" required>

      <button type="submit" class="btn btn-primary">Login</button>
    </form>
  </div>
</div>

<script src="assets/script.js"></script>
</body>
</html>
