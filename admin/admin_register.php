<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Registration</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
  <div class="card">
    <h2>Admin Registration</h2>

    <form method="POST" action="process_admin_register.php">
      <label>Full Name</label>
      <input type="text" name="full_name" required>

      <label>Email</label>
      <input type="email" name="email" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <button class="btn btn-primary">Create Admin</button>
    </form>
  </div>
</div>

</body>
</html>
