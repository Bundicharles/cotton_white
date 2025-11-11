$redirect = $_GET['redirect'] ?? 'index.php';
...
if ($stmt->execute()) {
  $_SESSION['client'] = $conn->insert_id;
  $_SESSION['client_name'] = $name;
  header("Location: $redirect");
  exit;
}
