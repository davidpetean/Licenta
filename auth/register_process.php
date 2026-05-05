<?php
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../register.php");
    exit;
}

$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$city = trim($_POST['city'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
    header("Location: ../register.php?error=empty_fields");
    exit;
}

if ($password !== $confirm_password) {
    header("Location: ../register.php?error=password_mismatch");
    exit;
}

$hasUppercase = preg_match('/[A-Z]/', $password);
$hasNumber = preg_match('/[0-9]/', $password);
$hasSpecial = preg_match('/[^a-zA-Z0-9]/', $password);
$hasMinLength = strlen($password) >= 8;

if (!$hasUppercase || !$hasNumber || !$hasSpecial || !$hasMinLength) {
    header("Location: ../register.php?error=weak_password");
    exit;
}

$check_email_sql = "SELECT id FROM users WHERE email = ?";
$stmt = $conn->prepare($check_email_sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    header("Location: ../register.php?error=email_exists");
    exit;
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$insert_sql = "INSERT INTO users (full_name, email, password, phone, city) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($insert_sql);
$stmt->bind_param("sssss", $full_name, $email, $hashed_password, $phone, $city);

if ($stmt->execute()) {
    header("Location: ../register.php?success=1");
    exit;
} else {
    header("Location: ../register.php?error=unknown");
    exit;
}
