<?php
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id']) || !isset($_GET['status'])) {
    header("Location: received_bookings.php");
    exit;
}

$booking_id = (int) $_GET['id'];
$new_status = $_GET['status'];

if (!in_array($new_status, ['approved', 'rejected'])) {
    header("Location: received_bookings.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$check_sql = "SELECT bookings.id
              FROM bookings
              JOIN cars ON bookings.car_id = cars.id
              WHERE bookings.id = ? AND cars.user_id = ?";

$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("ii", $booking_id, $user_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    header("Location: received_bookings.php");
    exit;
}

$update_sql = "UPDATE bookings SET status = ? WHERE id = ?";
$update_stmt = $conn->prepare($update_sql);
$update_stmt->bind_param("si", $new_status, $booking_id);
$update_stmt->execute();

header("Location: received_bookings.php?success=updated");
exit;