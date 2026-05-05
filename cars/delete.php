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

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: my_cars.php");
    exit;
}

$car_id = (int) $_GET['id'];
$user_id = $_SESSION['user_id'];

$img_sql = "SELECT image FROM car_images WHERE car_id = ?";
$img_stmt = $conn->prepare($img_sql);
$img_stmt->bind_param("i", $car_id);
$img_stmt->execute();
$img_result = $img_stmt->get_result();

while ($img = $img_result->fetch_assoc()) {
    $file_path = '../uploads/' . $img['image'];
    if (file_exists($file_path)) {
        unlink($file_path);
    }
}

$delete_sql = "DELETE FROM cars WHERE id = ? AND user_id = ?";
$delete_stmt = $conn->prepare($delete_sql);
$delete_stmt->bind_param("ii", $car_id, $user_id);
$delete_stmt->execute();

header("Location: my_cars.php?success=deleted");
exit;