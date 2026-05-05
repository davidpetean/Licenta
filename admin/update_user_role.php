<?php
require_once '../config/db.php';
require_once 'check_admin.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id']) || !isset($_GET['role'])) {
    header("Location: users.php");
    exit;
}

$user_id = (int) $_GET['id'];
$role = $_GET['role'];

if (!in_array($role, ['user', 'admin'])) {
    header("Location: users.php");
    exit;
}

$sql = "UPDATE users SET role = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $role, $user_id);
$stmt->execute();

header("Location: users.php?success=1");
exit;
