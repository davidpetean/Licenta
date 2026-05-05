<?php
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['car_id']) || !is_numeric($_GET['car_id'])) {
    header("Location: ../cars/list.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$car_id = (int) $_GET['car_id'];

$check_sql = "SELECT id FROM favorites WHERE user_id = ? AND car_id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("ii", $user_id, $car_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    $delete_sql = "DELETE FROM favorites WHERE user_id = ? AND car_id = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("ii", $user_id, $car_id);
    $delete_stmt->execute();
} else {
    $insert_sql = "INSERT INTO favorites (user_id, car_id) VALUES (?, ?)";
    $insert_stmt = $conn->prepare($insert_sql);
    $insert_stmt->bind_param("ii", $user_id, $car_id);
    $insert_stmt->execute();
}

$redirect = $_SERVER['HTTP_REFERER'] ?? '../cars/list.php';
header("Location: " . $redirect);
exit;
