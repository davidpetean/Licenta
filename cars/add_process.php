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
    header("Location: add.php");
    exit;
}

$user_id = $_SESSION['user_id'];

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
    header("Location: add.php?error=empty_fields");
    exit;
}

if ($year < 1990 || $year > 2035 || $price_per_day <= 0) {
    header("Location: add.php?error=invalid_values");
    exit;
}

$sql = "INSERT INTO cars (
            user_id,
            brand,
            model,
            year,
            fuel_type,
            transmission,
            seats,
            price_per_day,
            city,
            description
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    header("Location: add.php?error=unknown");
    exit;
}

$stmt->bind_param(
    "ississidss",
    $user_id,
    $brand,
    $model,
    $year,
    $fuel_type,
    $transmission,
    $seats,
    $price_per_day,
    $city,
    $description
);

if (!$stmt->execute()) {
    header("Location: add.php?error=unknown");
    exit;
}

$car_id = $stmt->insert_id;

if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
    $upload_dir = '../uploads/';

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];

    foreach ($_FILES['images']['name'] as $index => $original_name) {
        if ($_FILES['images']['error'][$index] !== 0) {
            continue;
        }

        $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed_extensions)) {
            header("Location: add.php?error=invalid_image_type");
            exit;
        }

        $new_image_name = time() . '_' . uniqid('', true) . '.' . $extension;
        $target_path = $upload_dir . $new_image_name;

        if (!move_uploaded_file($_FILES['images']['tmp_name'][$index], $target_path)) {
            header("Location: add.php?error=upload_error");
            exit;
        }

        $image_sql = "INSERT INTO car_images (car_id, image) VALUES (?, ?)";
        $image_stmt = $conn->prepare($image_sql);

        if ($image_stmt) {
            $image_stmt->bind_param("is", $car_id, $new_image_name);
            $image_stmt->execute();
            $image_stmt->close();
        }
    }
}

$stmt->close();

header("Location: add.php?success=1");
exit;