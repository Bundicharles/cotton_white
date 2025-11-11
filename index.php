<?php include 'db.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>White Cotton - Modern Events</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/app.js" defer></script>

  <style>
    /* Inline minimal modern style for demo, you can move to assets/css/style.css */
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0; padding: 0;
      background: #f8fafc;
      color: #222;
    }

    header.site-header {
      background: #003366;
      color: #fff;
      padding: 1rem 0;
    }
    header .wrap {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 90%;
      max-width: 1200px;
      margin: 0 auto;
    }
    header h1 { margin: 0; font-size: 1.5rem; }
    .site-nav a {
      color: #fff;
      text-decoration: none;
      margin: 0 0.8rem;
      transition: color 0.3s;
    }
    .site-nav a:hover { color: #00ccff; }

    .hero {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: center;
      padding: 4rem 1rem;
      background: linear-gradient(to right, #003366, #005f99);
      color: white;
    }
    .hero-inner {
      max-width: 1200px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 2rem;
    }
    .hero-copy { flex: 1 1 400px; }
    .hero-copy h2 { font-size: 2rem; margin-bottom: 1rem; }
    .hero-copy p { font-size: 1.1rem; margin-bottom: 1.5rem; }
    .btn-primary {
      background: #00ccff;
      color: #003366;
      padding: 0.7rem 1.5rem;
      border-radius: 6px;
      text-decoration: none;
      transition: 0.3s;
      font-weight: bold;
    }
    .btn-primary:hover { background: #fff; }

    .hero-media img {
      width: 100%;
      max-width: 500px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    .services {
      text-align: center;
      padding: 3rem 1rem;
      background: #fff;
    }
    .services h3 { font-size: 1.8rem; margin-bottom: 1.5rem; }
    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      max-width: 1000px;
      margin: 0 auto;
    }
    .service-card {
      background: #f0f5f9;
      border-radius: 10px;
      padding: 1.5rem;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }

    .gallery-preview {
      padding: 3rem 1rem;
    }
    .gallery-preview h3 {
      text-align: center;
      font-size: 1.8rem;
      margin-bottom: 2rem;
    }
    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      max-width: 1100px;
      margin: 0 auto;
    }
    .g-item {
      position: relative;
      overflow: hidden;
      border-radius: 10px;
      background: #e0e0e0;
    }
    .g-item img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      transition: transform 0.4s ease;
      display: block;
    }
    .g-item:hover img {
      transform: scale(1.1);
    }
    .g-caption {
      position: absolute;
      bottom: 0;
      width: 100%;
      text-align: center;
      background: rgba(0,0,0,0.6);
      color: #fff;
      padding: 0.5rem;
      font-size: 0.9rem;
      transition: 0.3s;
    }
    .g-item:hover .g-caption {
      background: rgba(0,0,0,0.8);
    }

    .btn-outline {
      display: inline-block;
      margin-top: 2rem;
      color: #003366;
      border: 2px solid #003366;
      padding: 0.6rem 1.2rem;
      border-radius: 6px;
      text-decoration: none;
      transition: 0.3s;
    }
    .btn-outline:hover {
      background: #003366;
      color: #fff;
    }

    footer {
      background: #003366;
      color: #fff;
      text-align: center;
      padding: 1rem;
      margin-top: 3rem;
    }
    footer .footer-actions a {
      color: #00ccff;
      margin: 0 0.5rem;
      text-decoration: none;
    }

    @media (max-width: 768px) {
      .hero-inner { flex-direction: column; text-align: center; }
      .hero-media img { max-width: 90%; }
    }
  </style>
</head>

<body>
<header class="site-header">
  <div class="wrap">
    <div class="brand">
      <h1>White Cotton</h1>
    </div>
    <nav class="site-nav">
      <a href="index.php">Home</a>
      <a href="gallery.php">Gallery</a>
      <a href="booking.php">Book</a>
      <a href="contact.php">Contact</a>
      <a href="admin/login.php" class="admin-link">Admin</a>
    </nav>
  </div>
</header>

<main>
  <section class="hero">
    <div class="hero-inner wrap">
      <div class="hero-copy">
        <h2>Professional Events. Modern Execution.</h2>
        <p>Corporate conferences, product launches, and elegant weddings across Kenya.</p>
        <a href="booking.php" class="btn-primary">Book Your Event</a>
      </div>
      <div class="hero-media">
        <img src="images/hero.jpg" alt="Elegant Event Setup">
      </div>
    </div>
  </section>

  <section class="services wrap">
    <h3>Our Services</h3>
    <div class="services-grid">
      <div class="service-card">
        <h4>Corporate Events</h4>
        <p>Conferences, product launches, and gala dinners handled seamlessly.</p>
      </div>
      <div class="service-card">
        <h4>Weddings</h4>
        <p>Elegant, bespoke wedding planning and coordination services.</p>
      </div>
      <div class="service-card">
        <h4>Private Parties</h4>
        <p>Birthdays, anniversaries, and intimate celebrations — made unforgettable.</p>
      </div>
    </div>
  </section>

  <section class="wrap gallery-preview">
    <h3>Recent Gallery</h3>
    <div class="gallery-grid">
      <?php
      $res = $conn->query("SELECT * FROM gallery ORDER BY uploaded_at DESC LIMIT 6");
      if ($res && $res->num_rows > 0) {
        while ($r = $res->fetch_assoc()) {
          $imagePath = 'admin/uploads/' . htmlspecialchars($r['image_name']);
          if (!file_exists($imagePath) || empty($r['image_name'])) {
            $imagePath = 'images/placeholder.jpg';
          }
          echo '<div class="g-item">
                  <img src="'. $imagePath .'" alt="'.htmlspecialchars($r['title']).'">
                  <div class="g-caption">'.htmlspecialchars($r['title']).'</div>
                </div>';
        }
      } else {
        echo '<p class="center">No gallery images yet. Check back soon!</p>';
      }
      ?>
    </div>
    <p class="center"><a href="gallery.php" class="btn-outline">View Gallery</a></p>
  </section>
</main>

<footer class="site-footer">
  <div class="wrap">
    <p>&copy; <?php echo date('Y'); ?> White Cotton. All rights reserved.</p>
    <div class="footer-actions">
      <a href="contact.php">Contact</a> |
      <a href="admin/login.php">Admin</a>
    </div>
  </div>
</footer>
</body>
</html>
