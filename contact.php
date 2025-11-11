<?php
// contact.php
session_start();
require_once 'db.php';

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $message = '<p class="error">Security error. Please try again.</p>';
    } else {
        $name  = trim($_POST['name'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $phone = trim($_POST['phone'] ?? '');
        $issue = trim($_POST['issue'] ?? '');

        if ($name && $email && $issue) {
            // Insert into DB
            $stmt = $conn->prepare("
                INSERT INTO inquiries (name, email, phone, message, created_at, status) 
                VALUES (?, ?, ?, ?, NOW(), 'new')
            ");
            $stmt->bind_param("ssss", $name, $email, $phone, $issue);
            $stmt->execute();

            // Optional: Email admin (uncomment if needed)
            /*
            $to = "whitecotton@events.co.ke";
            $subject = "New Inquiry: $name";
            $body = "Name: $name\nEmail: $email\nPhone: $phone\n\nMessage:\n$issue";
            $headers = "From: no-reply@whitecotton.co.ke";
            mail($to, $subject, $body, $headers);
            */

            $message = '<p class="success">Thank you! We\'ll get back to you soon.</p>';
            // Reset form
            $_POST = [];
        } else {
            $message = '<p class="error">Please fill in all required fields correctly.</p>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact | White Cotton</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Header -->
<header class="site-header">
    <div class="wrap">
        <div class="brand">
            <img src="images/logo1.png" alt="Logo" class="logo">
            <h1>White Cotton</h1>
        </div>
        <nav class="site-nav">
            <a href="index.php">Home</a>
            <a href="gallery.php">Gallery</a>
            <a href="booking.php">Book</a>
            <a href="contact.php" class="active">Contact</a>
        </nav>
    </div>
</header>

<!-- Main Content -->
<main class="wrap contact-page">
    <h2>Contact Us</h2>

    <!-- Contact Info -->
    <p>Call / WhatsApp: <a href="https://wa.me/254799511823" target="_blank">+254 799 511 823</a></p>
    <p>Email: <a href="mailto:whitecotton@events.co.ke">whitecotton@events.co.ke</a></p>

    <!-- Inquiry Form -->
    <form method="POST" class="booking-form">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <label for="name">Full Name *</label>
        <input type="text" name="name" id="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required placeholder="e.g. Jane Kamau">

        <label for="email">Email Address *</label>
        <input type="email" name="email" id="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required placeholder="jane@example.com">

        <label for="phone">Phone (Optional)</label>
        <input type="tel" name="phone" id="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" placeholder="+254 7xx xxx xxx">

        <label for="issue">Your Question or Issue *</label>
        <textarea name="issue" id="issue" rows="5" required placeholder="Tell us how we can help you..."><?= htmlspecialchars($_POST['issue'] ?? '') ?></textarea>

        <button type="submit">Send Message</button>
    </form>

    <!-- Success / Error Message -->
    <?php if ($message) echo $message; ?>

    <!-- Google Map (Kept exactly as requested) -->
    <div class="map" style="margin-top: 3rem;">
        <iframe 
            src="https://www.google.com/maps?q=Nairobi&output=embed" 
            loading="lazy" 
            style="width:100%;height:360px;border:0" 
            allowfullscreen="">
        </iframe>
    </div>
</main>

<!-- Footer -->
<footer class="site-footer">
    <div class="wrap">
        <p>&copy; <?= date('Y') ?> White Cotton</p>
    </div>
</footer>

</body>
</html>