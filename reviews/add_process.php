<?php
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../bookings/my_bookings.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$booking_id = (int) ($_POST['booking_id'] ?? 0);
$car_id = (int) ($_POST['car_id'] ?? 0);
$rating = (int) ($_POST['rating'] ?? 0);
$comment = trim($_POST['comment'] ?? '');

if (empty($booking_id) || empty($car_id) || empty($rating) || empty($comment)) {
    header("Location: add.php?booking_id=$booking_id&error=empty_fields");
    exit;
}

if ($rating < 1 || $rating > 5) {
    header("Location: add.php?booking_id=$booking_id&error=invalid_rating");
    exit;
}

$booking_sql = "SELECT id FROM bookings
                WHERE id = ?
                AND car_id = ?
                AND renter_id = ?
                AND status IN ('approved', 'completed')";

$booking_stmt = $conn->prepare($booking_sql);
$booking_stmt->bind_param("iii", $booking_id, $car_id, $user_id);
$booking_stmt->execute();
$booking_result = $booking_stmt->get_result();

if ($booking_result->num_rows === 0) {
    header("Location: ../bookings/my_bookings.php");
    exit;
}

$check_sql = "SELECT id FROM reviews WHERE booking_id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("i", $booking_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    header("Location: ../bookings/my_bookings.php?error=review_exists");
    exit;
}

$insert_sql = "INSERT INTO reviews (booking_id, reviewer_id, car_id, rating, comment)
               VALUES (?, ?, ?, ?, ?)";

$insert_stmt = $conn->prepare($insert_sql);
$insert_stmt->bind_param("iiiis", $booking_id, $user_id, $car_id, $rating, $comment);

if ($insert_stmt->execute()) {
    header("Location: ../cars/details.php?id=$car_id&success=review_added");
    exit;
}

header("Location: add.php?booking_id=$booking_id&error=unknown");
exit;
