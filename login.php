<?php
session_start();
include 'db.php';

$error = '';
$redirect = $_GET['redirect'] ?? 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  $stmt = $conn->prepare("SELECT * FROM clients WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $client = $result->fetch_assoc();
    if (password_verify($password, $client['password'])) {
      $_SESSION['client'] = $client['id'];
      $_SESSION['client_name'] = $client['name'];

      // restore pending booking if any
      if (isset($_SESSION['pending_booking'])) {
        header("Location: $redirect");
      } else {
        header("Location: client_dashboard.php");
      }
      exit;
    } else {
      $error = "Incorrect password!";
    }
  } else {
    $error = "Account not found. Please register below.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | White Cotton</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
  <div class="login-container">
    <div class="login-box">
      <h2>Login to Continue</h2>
      <?php if($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
      <form method="POST">
        <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
      </form>
      <p>Don’t have an account? <a href="register.php?redirect=<?= htmlspecialchars($redirect) ?>">Register</a></p>
    </div>
  </div>
</body>
</html>
