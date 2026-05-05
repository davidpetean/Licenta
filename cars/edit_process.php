<?php
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: my_cars.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$car_id = (int) ($_POST['car_id'] ?? 0);

$brand = trim($_POST['brand'] ?? '');
$model = trim($_POST['model'] ?? '');
$year = (int) ($_POST['year'] ?? 0);
$fuel_type = trim($_POST['fuel_type'] ?? '');
$transmission = trim($_POST['transmission'] ?? '');
$seats = !empty($_POST['seats']) ? (int) $_POST['seats'] : null;
$price_per_day = (float) ($_POST['price_per_day'] ?? 0);
$city = trim($_POST['city'] ?? '');
$description = trim($_POST['description'] ?? '');

if (empty($brand) || empty($model) || empty($year) || empty($price_per_day)) {
    header("Location: edit.php?id=$car_id&error=empty_fields");
    exit;
}

if ($year < 1990 || $year > 2035 || $price_per_day <= 0) {
    header("Location: edit.php?id=$car_id&error=invalid_values");
    exit;
}

$check_sql = "SELECT id FROM cars WHERE id = ? AND user_id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("ii", $car_id, $user_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    header("Location: my_cars.php");
    exit;
}

$sql = "UPDATE cars
        SET brand = ?, model = ?, year = ?, fuel_type = ?, transmission = ?, seats = ?, price_per_day = ?, city = ?, description = ?
        WHERE id = ? AND user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ssissidssii",
    $brand,
    $model,
    $year,
    $fuel_type,
    $transmission,
    $seats,
    $price_per_day,
    $city,
    $description,
    $car_id,
    $user_id
);

if ($stmt->execute()) {
    header("Location: my_cars.php?success=updated");
    exit;
}

header("Location: edit.php?id=$car_id&error=unknown");
exit;
