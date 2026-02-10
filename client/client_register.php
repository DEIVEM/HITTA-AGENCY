<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Client Registration | HITTA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../assets/style.css">


</head>
<body>


<!-- NAVBAR -->
<div class="navbar">
 <div class="logo">
  <img src="../assets/images/logohitta.png" alt="HITTA">
  HITTA
</div>
   <a href="/HITTAPROJECT/index.php">Home</a>
    <a href="index.php#login">Login</a>
  </div>
</div>



<!-- PAGE CONTENT -->
<div class="container">

  <div class="card">
    <h2>Client Registration</h2>
    <p>Create your client account to start requesting deliveries.</p>

   <form method="POST" action="process_client_register.php">

  <label>Full Name</label>
  <input type="text" name="full_name" required>

  <label>Email Address</label>
  <input type="email" name="email" required>

  <label>Phone Number</label>
  <input type="tel" name="phone" required>

  <label>Area of Residence</label>
  <input type="text" name="residence" required>

  <label>Business Address</label>
  <input type="text" name="business_address" required>

  <label>Business Description</label>
  <textarea name="business_description" required></textarea>

  <label>Create Password</label>
  <input type="password" name="password" required>

  <!-- ✅ TERMS -->
  <div class="form-check">
    <label class="checkbox-container">
        <input type="checkbox" name="terms" required>
        <span class="checkmark"></span>
        I have read and agree to the
        <a href="terms.php" target="_blank">Terms & Conditions</a>
    </label>
</div>


  <button type="submit" class="btn btn-primary">
    Register as Client
  </button>
</form>

    <p class="text-center">
      Already have an account?
      <a href="index.php#login">Login</a>
    </p>
  </div>

</div>

<footer class="footer">
  &copy; 2026 HITTA Delivery System
</footer>

</body>
</html>
