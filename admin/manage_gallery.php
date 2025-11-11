<?php
session_start();
if(!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
include '../db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Gallery | White Cotton Admin</title>
<link rel="stylesheet" href="admin_style.css">
<style>
.gallery-container {
  width: 90%;
  margin: 30px auto;
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
h2 { text-align: center; color: #0a2e5c; }
.upload-form {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 10px;
  margin-bottom: 25px;
}
.upload-form input[type="file"],
.upload-form input[type="text"] {
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #ccc;
}
.upload-form button {
  background: #0a2e5c;
  color: #fff;
  padding: 10px 20px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
}
.gallery-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 15px;
}
.gallery-item {
  position: relative;
  border-radius: 10px;
  overflow: hidden;
}
.gallery-item img {
  width: 100%;
  height: 150px;
  object-fit: cover;
}
.delete-btn {
  position: absolute;
  top: 8px;
  right: 8px;
  background: rgba(255,0,0,0.8);
  border: none;
  color: white;
  padding: 5px 8px;
  border-radius: 6px;
  cursor: pointer;
}
</style>
</head>
<body>

<header>
  <h1>Manage Gallery</h1>
  <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_bookings.php">Bookings</a>
    <a href="manage_gallery.php" class="active">Gallery</a>
    <a href="manage_admins.php">Admins</a>
    <a href="logout.php" class="logout">Logout</a>
  </nav>
</header>

<section class="gallery-container">
  <h2>Add New Image</h2>
  <form class="upload-form" action="manage_gallery.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="image" required>
    <input type="text" name="category" placeholder="Category (e.g. Wedding, Corporate)" required>
    <button type="submit" name="upload">Upload</button>
  </form>

  <div class="gallery-grid">
    <?php
    $result = $conn->query("SELECT * FROM gallery ORDER BY uploaded_at DESC");
    while($row = $result->fetch_assoc()) {
      echo "
        <div class='gallery-item'>
          <img src='../images/{$row['image_name']}' alt='{$row['category']}'>
          <form method='POST' style='position:absolute;top:0;right:0;'>
            <input type='hidden' name='id' value='{$row['id']}'>
            <button name='delete' class='delete-btn'>&times;</button>
          </form>
        </div>
      ";
    }
    ?>
  </div>
</section>

</body>
</html>

<?php
// Handle Upload
if(isset($_POST['upload'])) {
  $image = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];
  $category = $_POST['category'];

  $targetDir = __DIR__ . "/../images/" . basename($image);
  if(move_uploaded_file($tmp, $targetDir)) {
    $conn->query("INSERT INTO gallery (image_name, category, uploaded_at) VALUES ('$image', '$category', NOW())");
    echo "<script>alert('Image uploaded successfully!');window.location='manage_gallery.php';</script>";
  } else {
    echo "<script>alert('Upload failed. Please check permissions.');</script>";
  }
}

// Handle Delete
if(isset($_POST['delete'])) {
  $id = $_POST['id'];
  $res = $conn->query("SELECT image_name FROM gallery WHERE id=$id");
  $img = $res->fetch_assoc()['image_name'];
  unlink("../images/$img");
  $conn->query("DELETE FROM gallery WHERE id=$id");
  echo "<script>alert('Image deleted successfully!');window.location='manage_gallery.php';</script>";
}
?>
