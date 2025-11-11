<?php
session_start();
include '../db.php';

// Redirect if already logged in
if (isset($_SESSION['admin'])) {
  header("Location: dashboard.php");
  exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);

  $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    if (password_verify($password, $admin['password'])) {
      $_SESSION['admin'] = $admin['username'];
      header("Location: dashboard.php");
      exit;
    } else {
      $error = "Invalid password!";
    }
  } else {
    $error = "No admin found with that username!";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | White Cotton</title>
<link rel="stylesheet" href="admin_style.css">
</head>
<body class="login-body">
  <div class="login-container">
    <div class="login-box">
      <h2>Admin Login</h2>
      <?php if (!empty($error)): ?>
        <p class="error"><?= $error ?></p>
      <?php endif; ?>
      <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
      </form>
      <p class="footer-text">© 2025 White Cotton Event Planners</p>
    </div>
  </div>
</body>
</html>
