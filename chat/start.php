<?php
require_once '../config/db.php';

/** @var mysqli $conn */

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

$car_id = (int) $_GET['car_id'];
$renter_id = $_SESSION['user_id'];

$sql = "SELECT user_id FROM cars WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $car_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: ../cars/list.php");
    exit;
}

$car = $result->fetch_assoc();
$owner_id = $car['user_id'];

if ($owner_id == $renter_id) {
    header("Location: ../cars/details.php?id=$car_id");
    exit;
}

$check_sql = "SELECT id FROM conversations 
              WHERE car_id = ? AND owner_id = ? AND renter_id = ?";

$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("iii", $car_id, $owner_id, $renter_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    $conversation = $check_result->fetch_assoc();
    $conversation_id = $conversation['id'];
} else {
    $insert_sql = "INSERT INTO conversations (car_id, owner_id, renter_id)
                   VALUES (?, ?, ?)";
    $insert_stmt = $conn->prepare($insert_sql);
    $insert_stmt->bind_param("iii", $car_id, $owner_id, $renter_id);
    $insert_stmt->execute();

    $conversation_id = $insert_stmt->insert_id;
}

header("Location: conversation.php?id=$conversation_id");
exit;
