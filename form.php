<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Charity Foundation - Sign In / Register</title>
  <link rel="stylesheet" href="form.css">
  
  <script src="form.js"></script>
</head>
<body>

<div class="container">

  <!-- Sign In Form -->
  <div class="entry-form active" id="Sign">
    <form action="connection.php" method="POST">
      <div class="logo">
        <img src="files/logo.jpg" alt="logo">
      </div>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="signin">Sign In</button>
    </form>
    <div id="link">
      <p>Don't have an account? <a href="#" onclick="showForm('Register')">Register</a></p>
    </div>
  </div>

  <!-- Register Form -->
  <div class="entry-form" id="Register">
    <form action="connection.php" method="POST">
      <div class="logo">
        <img src="files/logo.jpg" alt="logo">
      </div>
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="password" name="confirm_password" placeholder="Confirm Password" required>
      
      <select class="select-role" name="role" required>
        <option value="" disabled selected>-- Choose Role --</option>
        <option value="donor">Donor</option>
        <option value="admin">Admin</option>
      </select>

      <button type="submit" name="register">Register</button>
    </form>
    <div id="link">
      <p>Already have an account? <a href="#" onclick="showForm('Sign')">SignIn</a></p>
    </div>
  </div>

</div>

</body>
</html>
