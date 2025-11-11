<?php
// admin/inquiries.php
session_start();
require_once '../db.php';

// === USE YOUR EXISTING LOGIN SESSION VARIABLE ===
// Change this line to match your login system
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Mark as read
if (isset($_GET['mark_read'])) {
    $id = (int)$_GET['mark_read'];
    $stmt = $conn->prepare("UPDATE inquiries SET status = 'read' WHERE id = ? AND status = 'new'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: inquiries.php");
    exit;
}

// Fetch inquiries
$result = $conn->query("
    SELECT id, name, email, phone, message, created_at, status 
    FROM inquiries 
    ORDER BY created_at DESC
");

// Stats
$total = $conn->query("SELECT COUNT(*) FROM inquiries")->fetch_row()[0];
$unread = $conn->query("SELECT COUNT(*) FROM inquiries WHERE status = 'new'")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inquiries | Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-container { padding: 2rem; }
        h2 { text-align: center; margin-bottom: 0.5rem; color: var(--text-dark); }
        .stats { text-align: center; margin-bottom: 1.5rem; font-size: 1.1rem; }
        .stats strong { color: var(--blue); }
        .stats .unread { color: #28a745; font-weight: 700; }

        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--white);
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            border-radius: 12px;
            overflow: hidden;
            margin-top: 1rem;
        }
        th {
            background: var(--blue);
            color: white;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
        }
        td { padding: 1rem; border-bottom: 1px solid #eee; vertical-align: top; }
        tr:hover { background: #f8fbff; }

        .badge {
            padding: 0.35rem 0.7rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .badge.new { background: #28a745; color: white; }
        .badge.read { background: #6c757d; color: white; }

        .message { max-width: 320px; word-wrap: break-word; font-size: 0.95rem; color: var(--text-light); }
        .actions { white-space: nowrap; }

        .btn {
            display: inline-block;
            padding: 0.5rem 0.9rem;
            margin-right: 0.5rem;
            border-radius: 6px;
            font-size: 0.85rem;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-reply {
            background: #0d6efd;
            color: white;
        }
        .btn-reply:hover { background: #0b5ed7; }
        .btn-read {
            background: #198754;
            color: white;
        }
        .btn-read:hover { background: #157347; }

        .logout {
            display: block;
            text-align: center;
            margin: 2rem 0 1rem;
            color: var(--blue);
            font-weight: 600;
            text-decoration: none;
        }
        .logout:hover { text-decoration: underline; }

        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr { display: block; }
            thead tr { position: absolute; top: -9999px; left: -9999px; }
            tr {
                margin-bottom: 1.5rem;
                border: 1px solid #ddd;
                border-radius: 10px;
                padding: 1rem;
                background: white;
            }
            td {
                border: none;
                position: relative;
                padding-left: 50%;
                padding-bottom: 1rem;
            }
            td::before {
                content: attr(data-label);
                position: absolute;
                left: 1rem;
                width: 45%;
                font-weight: 600;
                color: var(--text-dark);
            }
            .actions { text-align: center; }
            .btn { display: block; width: 100%; margin: 0.5rem 0; }
        }
    </style>
</head>
<body>

<div class="wrap admin-container">
    <h2>Inquiries Dashboard</h2>
    <p class="stats">
        Total: <strong><?= $total ?></strong> | 
        Unread: <strong class="unread"><?= $unread ?></strong>
    </p>

    <a href="logout.php" class="logout">Logout</a>

    <?php if ($result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Date & Time</th>
                <th>Client</th>
                <th>Contact</th>
                <th>Message</th>
                <th>Status</th>
                <th class="actions">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td data-label="Date">
                    <strong><?= date('M j, Y', strtotime($row['created_at'])) ?></strong><br>
                    <small style="color:#777"><?= date('g:i A', strtotime($row['created_at'])) ?></small>
                </td>
                <td data-label="Name">
                    <strong><?= htmlspecialchars($row['name']) ?></strong>
                </td>
                <td data-label="Contact">
                    <a href="mailto:<?= htmlspecialchars($row['email']) ?>">
                        <?= htmlspecialchars($row['email']) ?>
                    </a><br>
                    <?php if ($row['phone']): ?>
                        <small><a href="tel:<?= htmlspecialchars($row['phone']) ?>" style="color:#28a745">
                            <?= htmlspecialchars($row['phone']) ?>
                        </a></small>
                    <?php endif; ?>
                </td>
                <td data-label="Message" class="message">
                    <?= nl2br(htmlspecialchars($row['message'])) ?>
                </td>
                <td data-label="Status">
                    <span class="badge <?= $row['status'] ?>">
                        <?= ucfirst($row['status']) ?>
                    </span>
                </td>
                <td data-label="Actions" class="actions">
                    <!-- Reply Button -->
                    <a href="mailto:<?= urlencode($row['email']) ?>?subject=Re: Your Inquiry&body=Hi <?= urlencode($row['name']) ?>%0D%0A%0D%0AThank you for contacting White Cotton.%0D%0A%0D%0ARegarding your message:%0D%0A%22<?= urlencode($row['message']) ?>%22%0D%0A%0D%0A[Your reply here]%0D%0A%0D%0ABest regards,%0D%0AWhite Cotton Team"
                       class="btn btn-reply" target="_blank">
                       Reply
                    </a>

                    <!-- Mark as Read -->
                    <?php if ($row['status'] === 'new'): ?>
                        <a href="?mark_read=<?= $row['id'] ?>" class="btn btn-read"
                           onclick="return confirm('Mark as read?')">
                           Mark Read
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="text-align:center; color:#888; margin:3rem 0; font-size:1.1rem;">
            No inquiries yet.
        </p>
    <?php endif; ?>
</div>

</body>
</html>