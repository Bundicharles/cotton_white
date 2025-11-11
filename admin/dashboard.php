<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../db.php';

// === FETCH UNREAD INQUIRIES COUNT ===
$unread_result = $conn->query("SELECT COUNT(*) FROM inquiries WHERE status = 'new'");
$unread_count = $unread_result ? (int)$unread_result->fetch_row()[0] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | White Cotton</title>
    <link rel="stylesheet" href="admin_style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<header>
    <h1>White Cotton Admin Dashboard</h1>
    <nav>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="manage_bookings.php">Bookings</a>
        <a href="manage_gallery.php">Gallery</a>
        <a href="manage_services.php">Services</a> <!-- NEW -->
        <a href="inquiries.php">
            Inquiries
            <?php if ($unread_count > 0): ?>
                <span class="badge"><?= $unread_count ?></span>
            <?php endif; ?>
        </a>
        <a href="manage_admins.php">Admins</a>
        <a href="logout.php" class="logout">Logout</a>
    </nav>
</header>

<section class="stats">
    <div class="card">
        <h2 id="totalBookings">0</h2>
        <p>Total Bookings</p>
    </div>
    <div class="card">
        <h2 id="approved">0</h2>
        <p>Approved</p>
    </div>
    <div class="card">
        <h2 id="pending">0</h2>
        <p>Pending</p>
    </div>
    <div class="card">
        <h2 id="gallery">0</h2>
        <p>Gallery Images</p>
    </div>
</section>

<section class="chart-container">
    <canvas id="bookingChart"></canvas>
</section>

<script>
fetch('dashboard_stats.php')
    .then(response => {
        if (!response.ok) throw new Error('Network error');
        return response.json();
    })
    .then(data => {
        // Update stats
        document.getElementById('totalBookings').innerText = data.total_bookings || 0;
        document.getElementById('approved').innerText = data.approved || 0;
        document.getElementById('pending').innerText = data.pending || 0;
        document.getElementById('gallery').innerText = data.gallery || 0;

        // Render Chart
        new Chart(document.getElementById('bookingChart'), {
            type: 'bar',
            data: {
                labels: ['Approved', 'Pending'],
                datasets: [{
                    label: 'Bookings',
                    data: [data.approved || 0, data.pending || 0],
                    backgroundColor: ['#007bff', '#cccccc'],
                    borderColor: ['#0056b3', '#999999'],
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                plugins: {
                    title: {
                        display: true,
                        text: 'Booking Status Overview',
                        font: { size: 16, weight: 'bold' },
                        padding: { top: 10, bottom: 20 }
                    },
                    legend: { display: false }
                },
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, font: { size: 12 } },
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: { grid: { display: false } }
                },
                animation: {
                    duration: 1200,
                    easing: 'easeOutQuart'
                }
            }
        });
    })
    .catch(err => {
        console.error('Failed to load dashboard data:', err);
        alert('Error loading dashboard. Please refresh.');
    });
</script>

</body>
</html>