<?php
include '../db.php';

$data = [
  'total_bookings' => 0,
  'approved' => 0,
  'pending' => 0,
  'gallery' => 0
];

$res = $conn->query("SELECT COUNT(*) AS total FROM bookings");
$data['total_bookings'] = $res->fetch_assoc()['total'];

$res = $conn->query("SELECT COUNT(*) AS approved FROM bookings WHERE status='approved'");
$data['approved'] = $res->fetch_assoc()['approved'];

$res = $conn->query("SELECT COUNT(*) AS pending FROM bookings WHERE status='pending'");
$data['pending'] = $res->fetch_assoc()['pending'];

$res = $conn->query("SELECT COUNT(*) AS gallery FROM gallery");
$data['gallery'] = $res->fetch_assoc()['gallery'];

header('Content-Type: application/json');
echo json_encode($data);
?>