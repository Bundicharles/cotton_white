<?php
include '../db.php';
$slug = 'weddings'; // Change per file: 'corporate', 'private'

$stmt = $conn->prepare("SELECT * FROM services WHERE slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
$service = $stmt->get_result()->fetch_assoc();

if (!$service) {
    http_response_code(404);
    echo "<h2>Service not found.</h2>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($service['title']) ?> | White Cotton</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include '../header.php'; ?>

<main class="wrap" style="padding:3rem 0; max-width:900px; margin:auto;">
    <h1 style="text-align:center; color:#0056b3; margin-bottom:1.5rem;">
        <?= htmlspecialchars($service['title']) ?>
    </h1>

    <?php if ($service['image_name']): ?>
        <div style="text-align:center; margin:2rem 0;">
            <img src="../images/<?= htmlspecialchars($service['image_name']) ?>" 
                 alt="<?= htmlspecialchars($service['title']) ?>" 
                 style="max-width:100%; height:auto; border-radius:12px; box-shadow:0 6px 16px rgba(0,0,0,0.1);">
        </div>
    <?php endif; ?>

    <div style="line-height:1.8; color:#444; font-size:1.1rem;">
        <?= nl2br(htmlspecialchars($service['description'])) ?>
    </div>

    <div style="text-align:center; margin-top:2.5rem;">
        <a href="../booking.php" class="btn-primary">Book This Service</a>
    </div>
</main>

<?php include '../footer.php'; ?>
</body>
</html>