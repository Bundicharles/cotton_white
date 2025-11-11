<?php
include 'db.php';

// === AUTO-DETECT BOOKINGS TABLE COLUMNS ===
$columns_query = $conn->query("SHOW COLUMNS FROM bookings");
$available_columns = [];
while ($col = $columns_query->fetch_assoc()) {
    $available_columns[] = $col['Field'];
}

// Default safe columns (always exist)
$safe_columns = ['name', 'email', 'phone', 'event_type', 'guests', 'message', 'status', 'created_at'];
$insert_columns = array_intersect($safe_columns, $available_columns);

// Add optional columns if they exist
if (in_array('event_date', $available_columns)) $insert_columns[] = 'event_date';
if (in_array('client_id', $available_columns)) $insert_columns[] = 'client_id';

// Build dynamic INSERT
$placeholders = str_repeat('?,', count($insert_columns) - 1) . '?';
$insert_sql = "INSERT INTO bookings (" . implode(',', $insert_columns) . ") VALUES ($placeholders)";

// Prepare values
$values = [];
$types = '';

// Handle form submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $event_type  = $_POST['event_type'] ?? '';
    $event_date  = $_POST['event_date'] ?? '';
    $guests      = (int)($_POST['guests'] ?? 0);
    $message_txt = trim($_POST['message'] ?? '');

    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($event_type) || $guests < 1) {
        $message = '<p class="error">Please fill all required fields.</p>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<p class="error">Invalid email.</p>';
    } else {
        // Build bind params
        foreach ($insert_columns as $col) {
            switch ($col) {
                case 'name': $values[] = $name; $types .= 's'; break;
                case 'email': $values[] = $email; $types .= 's'; break;
                case 'phone': $values[] = $phone; $types .= 's'; break;
                case 'event_type': $values[] = $event_type; $types .= 's'; break;
                case 'event_date': $values[] = $event_date; $types .= 's'; break;
                case 'guests': $values[] = $guests; $types .= 'i'; break;
                case 'message': $values[] = $message_txt; $types .= 's'; break;
                case 'status': $values[] = 'pending'; $types .= 's'; break;
                case 'created_at': $values[] = date('Y-m-d H:i:s'); $types .= 's'; break;
                case 'client_id': $values[] = null; $types .= 'i'; break;
            }
        }

        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param($types, ...$values);

        if ($stmt->execute()) {
            $message = '<p class="success">Booking sent! We’ll contact you soon.</p>';
            // Reset
            $name = $email = $phone = $event_type = $event_date = $guests = $message_txt = '';
        } else {
            $message = '<p class="error">Error: ' . $stmt->error . '</p>';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Event | White Cotton</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<!-- Classic Header -->
<header class="classic-header">
    <div class="wrap">
        <div class="brand">
            <img src="images/logo1.png" alt="Logo" class="logo">
            <span>White Cotton</span>
        </div>
        <nav class="site-nav">
            <a href="index.php">Home</a>
            <a href="gallery.php">Gallery</a>
            <a href="booking.php" class="active">Book</a>
            <a href="contact.php">Contact</a>
        </nav>
        <div class="menu-toggle" onclick="toggleMenu()">Menu</div>
    </div>
</header>

<!-- Booking Form -->
<section class="booking-form">
    <div class="wrap">
        <h2 style="text-align:center; margin-bottom:1.5rem; color:var(--blue);">Book Your Event</h2>
        <?= $message ?>

        <form method="POST" action="">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <input type="text" name="name" placeholder="Full Name *" value="<?= htmlspecialchars($name ?? '') ?>" required>
                <input type="email" name="email" placeholder="Email *" value="<?= htmlspecialchars($email ?? '') ?>" required>
                <input type="tel" name="phone" placeholder="Phone *" value="<?= htmlspecialchars($phone ?? '') ?>" required>
                <select name="event_type" required>
                    <option value="">Event Type *</option>
                    <option value="wedding" <?= ($event_type ?? '') === 'wedding' ? 'selected' : '' ?>>Wedding</option>
                    <option value="corporate" <?= ($event_type ?? '') === 'corporate' ? 'selected' : '' ?>>Corporate</option>
                    <option value="private" <?= ($event_type ?? '') === 'private' ? 'selected' : '' ?>>Private Party</option>
                </select>
                <?php if (in_array('event_date', $available_columns)): ?>
                    <input type="date" name="event_date" value="<?= htmlspecialchars($event_date ?? '') ?>" required>
                <?php endif; ?>
                <input type="number" name="guests" placeholder="Guests *" min="1" value="<?= htmlspecialchars($guests ?? '') ?>" required>
            </div>
            <textarea name="message" placeholder="Message (optional)" rows="4" style="margin-top:1rem; width:100%;"><?= htmlspecialchars($message_txt ?? '') ?></textarea>
            <button type="submit" style="margin-top:1rem; width:100%;">Submit Booking</button>
        </form>
    </div>
</section>

<!-- Footer -->
<footer class="site-footer">
    <div class="wrap">
        <p>© <?= date('Y') ?> White Cotton Event Planners. All rights reserved.</p>
    </div>
</footer>

<script>
    function toggleMenu() {
        document.querySelector('.site-nav').classList.toggle('active');
    }
</script>

</body>
</html>