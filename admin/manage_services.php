<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
include '../db.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $description = trim($_POST['description']);
    $image_name = $_POST['image_name'] ?: null;

    $stmt = $conn->prepare("UPDATE services SET description = ?, image_name = ? WHERE id = ?");
    $stmt->bind_param("ssi", $description, $image_name, $id);
    $stmt->execute();
    $message = "<p style='color:green; font-weight:600;'>Service updated successfully!</p>";
}

$services = $conn->query("SELECT * FROM services ORDER BY id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Services | Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { background:#f8f9fa; padding:2rem; }
        .wrap { max-width:1000px; }
        .service-form { background:white; padding:25px; border-radius:12px; margin-bottom:25px; box-shadow:0 3px 10px rgba(0,0,0,0.08); }
        .service-form h3 { margin-top:0; color:#0056b3; }
        label { display:block; margin:12px 0 6px; font-weight:600; color:#333; }
        textarea, select { width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; font-family:inherit; }
        textarea { height:140px; resize:vertical; }
        .btn { background:#0056b3; color:white; padding:10px 20px; border:none; border-radius:8px; cursor:pointer; font-weight:600; margin-top:10px; }
        .btn:hover { background:#004494; }
        .back-link { display:inline-block; margin-bottom:20px; color:#0056b3; text-decoration:none; font-weight:600; }
        .back-link:hover { text-decoration:underline; }
    </style>
</head>
<body>
<div class="wrap">
    <h2>Manage Services</h2>
    <a href="dashboard.php" class="back-link">Back to Dashboard</a>

    <?= $message ?>

    <?php while ($s = $services->fetch_assoc()): ?>
    <form method="POST" class="service-form">
        <h3><?= htmlspecialchars($s['title']) ?></h3>
        <input type="hidden" name="id" value="<?= $s['id'] ?>">

        <label>Description</label>
        <textarea name="description" required><?= htmlspecialchars($s['description']) ?></textarea>

        <label>Featured Image (from Gallery)</label>
        <select name="image_name">
            <option value="">No Image</option>
            <?php
            $images = $conn->query("SELECT image_name, category FROM gallery ORDER BY uploaded_at DESC");
            while ($img = $images->fetch_assoc()):
            ?>
                <option value="<?= $img['image_name'] ?>" <?= $img['image_name'] === $s['image_name'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($img['category']) ?> - <?= htmlspecialchars($img['image_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" class="btn">Update Service</button>
    </form>
    <?php endwhile; ?>
</div>
</body>
</html>