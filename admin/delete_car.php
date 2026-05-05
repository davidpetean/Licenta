<?php
require_once '../config/db.php';
require_once 'check_admin.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: cars.php");
    exit;
}

$car_id = (int) $_GET['id'];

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

$sql = "DELETE FROM cars WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $car_id);
$stmt->execute();

header("Location: cars.php?success=1");
exit;
