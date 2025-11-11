<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Gallery | White Cotton Event Planners</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Optional: Google Fonts (Poppins is already in your CSS) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<!-- ==================== CLASSIC HEADER (ADDED) ==================== -->
<header class="classic-header">
    <div class="wrap">
        <div class="brand">
            <img src="images/logo1.png" alt="Logo" class="logo">
            <span>White Cotton Event Planners</span>
        </div>

        <!-- Mobile Menu Toggle -->
        <div class="menu-toggle" onclick="toggleMenu()">Menu</div>

        <nav class="site-nav" id="main-nav">
            <a href="index.php">Home</a>
            <a href="gallery.php" class="active">Gallery</a>
            <a href="contact.php">Contact</a>
            <a href="booking.php">Book Event</a>
        </nav>
    </div>
</header>
<!-- ============================================================= -->

<!-- ==================== GALLERY SECTION ==================== -->
<section class="gallery-page wrap center">
    <h2>Our Work</h2>
    <div class="gallery-grid">
        <?php
        $result = $conn->query("SELECT * FROM gallery ORDER BY uploaded_at DESC");
        while ($row = $result->fetch_assoc()) {
            echo '<div class="g-item">
                    <img src="images/' . htmlspecialchars($row['image_name']) . '" alt="' . htmlspecialchars($row['category']) . '">
                    <div class="g-caption">' . htmlspecialchars($row['category']) . '</div>
                  </div>';
        }
        ?>
    </div>
</section>
<!-- ========================================================= -->

<footer class="site-footer">
    <p>© 2025 White Cotton Event Planners</p>
</footer>

<script>
    function toggleMenu() {
        document.getElementById('main-nav').classList.toggle('active');
    }
</script>
</body>
</html>