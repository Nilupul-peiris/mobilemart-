<?php
session_start();
include('../includes/db.php');

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  // Simple hardcoded credentials (you can store these in DB later)
  $admin_user = 'admin';
  $admin_pass = '12345'; // you can change this to whatever you like

  if ($username === $admin_user && $password === $admin_pass) {
    $_SESSION['admin'] = $username;
    header('Location: index.php');
    exit;
  } else {
    $error = "Invalid username or password!";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login | MobileMart</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f4f4; margin: 0; }
    .login-container { width: 350px; margin: 100px auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #333; margin-bottom: 20px; }
    input { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 5px; }
    button { background: #007bff; color: #fff; border: none; padding: 10px 15px; border-radius: 5px; width: 100%; cursor: pointer; }
    button:hover { background: #0056b3; }
    .error { color: red; text-align: center; margin-bottom: 10px; }
    a { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #007bff; }
    a:hover { text-decoration: underline; }
  </style>
</head>
<body>

<div class="login-container">
  <h2>Admin Login</h2>
  <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
  <a href="../index.php">← Back to Home</a>
</div>

</body>
</html>
