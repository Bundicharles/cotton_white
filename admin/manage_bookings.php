<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../db.php';

// === AUTO-DETECT BOOKINGS TABLE COLUMNS ===
$columns_result = $conn->query("SHOW COLUMNS FROM bookings");
$columns = [];
while ($col = $columns_result->fetch_assoc()) {
    $columns[$col['Field']] = true;
}

// Default safe fields
$safe_fields = ['id', 'name', 'email', 'phone', 'event_type', 'event_date', 'guests', 'message', 'status', 'created_at'];
$allowed_fields = array_intersect($safe_fields, array_keys($columns));

// Handle status update
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'], $_POST['booking_id'])) {
    $booking_id = (int)$_POST['booking_id'];
    $new_status = $_POST['new_status'] ?? '';

    if (in_array($new_status, ['pending', 'approved', 'rejected'])) {
        $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $booking_id);
        if ($stmt->execute()) {
            $message = '<p class="success">Status updated successfully.</p>';
        } else {
            $message = '<p class="error">Update failed.</p>';
        }
        $stmt->close();
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_bookings.php");
    exit;
}

// Fetch bookings
$bookings = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings | Admin</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<header>
    <h1>White Cotton Admin</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_bookings.php" class="active">Bookings</a>
        <a href="manage_gallery.php">Gallery</a>
        <a href="manage_services.php">Services</a>
        <a href="inquiries.php">Inquiries</a>
        <a href="manage_admins.php">Admins</a>
        <a href="logout.php" class="logout">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Manage Bookings</h2>
    <?= $message ?>

    <?php if ($bookings && $bookings->num_rows > 0): ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Event</th>
                    <?php if (isset($columns['event_date'])): ?><th>Date</th><?php endif; ?>
                    <th>Guests</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($b = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($b['id']) ?></td>
                        <td><?= htmlspecialchars($b['name'] ?? '') ?></td>
                        <td><?= htmlspecialchars($b['email'] ?? '') ?></td>
                        <td><?= htmlspecialchars($b['phone'] ?? '') ?></td>
                        <td><?= htmlspecialchars(ucfirst($b['event_type'] ?? '')) ?></td>
                        <?php if (isset($columns['event_date'])): ?>
                            <td><?= htmlspecialchars($b['event_date'] ?? '') ?></td>
                        <?php endif; ?>
                        <td><?= htmlspecialchars($b['guests'] ?? '') ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                <select name="new_status" onchange="this.form.submit()">
                                    <option value="pending" <?= ($b['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="approved" <?= ($b['status'] ?? '') === 'approved' ? 'selected' : '' ?>>Approved</option>
                                    <option value="rejected" <?= ($b['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                        <td>
                            <a href="?delete=<?= $b['id'] ?>" 
                               onclick="return confirm('Delete this booking?')" 
                               class="btn-delete">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No bookings yet.</p>
    <?php endif; ?>
</div>

</body>
</html>