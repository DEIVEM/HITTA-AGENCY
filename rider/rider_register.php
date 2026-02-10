<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Rider Registration | HITTA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">
 <div class="logo">
  <img src="../assets/images/logohitta.png" alt="HITTA">
  HITTA
</div>

  <div>
    <a href="/HITTAPROJECT/index.php">Home</a>
    <a href="/HITTAPROJECT/index.php#login">Login</a>
  </div>
</div>

<div class="container">
  <div class="card">
    <h2>Rider Registration</h2>
    <p>Apply to become a HITTA delivery rider.</p>

    <form method="POST" action="process_rider_register.php" enctype="multipart/form-data">

      <label>Full Name</label>
      <input type="text" name="full_name" required>

      <label>Email Address</label>
      <input type="email" name="email" required>

      <label>Phone Number</label>
      <input type="tel" name="phone" required>

      <label>Area of Residence</label>
      <input type="text" name="residence" required>

      <label>Password</label>
      <input type="password" name="password" required minlength="8">

      <label>Confirm Password</label>
      <input type="password" name="confirm_password" required minlength="8">

      <hr>

      <label>ID Document</label>
      <input type="file" name="id_doc" required>

      <label>Passport Photo</label>
      <input type="file" name="passport_photo" required>

      <label>Driving License</label>
      <input type="file" name="driving_license" required>

      <label>Curriculum Vitae (CV)</label>
      <input type="file" name="cv" required>

      <label>Certificate of Good Conduct</label>
      <input type="file" name="good_conduct" required>

      <hr>

      <<div class="form-check">
    <label class="checkbox-container">
        <input type="checkbox" name="terms" required>
        <span class="checkmark"></span>
        I have read and agree to the
        <a href="terms.php" target="_blank">Terms & Conditions</a>
    </label>
</div>


      <button type="submit">Submit Rider Application</button>
    </form>

    <small>Note: Rider accounts require admin approval.</small>
  </div>
</div>

</body>
</html>
