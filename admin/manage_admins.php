<?php
session_start();

// Ensure only logged-in admin can access
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Connect to database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "white_cotton";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Handle add new admin
if (isset($_POST['add_admin'])) {
    $new_username = trim($_POST['username']);
    $new_password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    if (!empty($new_username) && !empty($_POST['password'])) {
        $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $new_username, $new_password);
        if ($stmt->execute()) {
            $msg = "New admin added successfully!";
        } else {
            $error = "Error adding admin (maybe username exists).";
        }
        $stmt->close();
    } else {
        $error = "Please fill in all fields.";
    }
}

// Handle delete admin
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $current_admin = $_SESSION['admin'];

    // Prevent admin from deleting themselves
    $selfCheck = $conn->prepare("SELECT username FROM admins WHERE id=?");
    $selfCheck->bind_param("i", $id);
    $selfCheck->execute();
    $res = $selfCheck->get_result()->fetch_assoc();
    if ($res && $res['username'] == $current_admin) {
        $error = "You cannot delete your own account.";
    } else {
        $conn->query("DELETE FROM admins WHERE id = $id");
        $msg = "Admin deleted successfully.";
    }
    $selfCheck->close();
}

// Fetch all admins
$result = $conn->query("SELECT * FROM admins ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Admins | White Cotton Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../style.css">
<style>
  body {
    background-color: #f9f9f9;
  }
  .admin-container {
    max-width: 900px;
    margin: 40px auto;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
  }
  h2 {
    text-align: center;
    color: var(--primary);
    margin-bottom: 30px;
  }
  form {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    margin-bottom: 30px;
  }
  input[type="text"], input[type="password"] {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    width: 200px;
  }
  button {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    background-color: var(--primary);
    color: #fff;
    cursor: pointer;
  }
  table {
    width: 100%;
    border-collapse: collapse;
  }
  th, td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: left;
  }
  th {
    background-color: var(--primary);
    color: #fff;
  }
  tr:hover {
    background-color: #f2f2f2;
  }
  .delete {
    background-color: #dc3545;
    padding: 5px 10px;
    color: white;
    border-radius: 5px;
    text-decoration: none;
  }
  .delete:hover {
    background-color: #b52b36;
  }
  .msg, .error {
    text-align: center;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
  }
  .msg {
    background-color: #e8fbe8;
    color: green;
  }
  .error {
    background-color: #ffecec;
    color: red;
  }
  @media (max-width: 600px) {
    input, button {
      width: 100%;
    }
  }
</style>
</head>
<body>
  <div class="admin-container">
    <h2>Manage Admin Accounts</h2>

    <?php
    if (isset($msg)) echo "<p class='msg'>$msg</p>";
    if (isset($error)) echo "<p class='error'>$error</p>";
    ?>

    <form method="POST">
      <input type="text" name="username" placeholder="New admin username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="add_admin">Add Admin</button>
    </form>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Username</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td>
              <?php if ($row['username'] != $_SESSION['admin']): ?>
                <a href="?delete=<?= $row['id'] ?>" class="delete" onclick="return confirm('Delete this admin?');">Delete</a>
              <?php else: ?>
                <span style="color: gray;">(You)</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
