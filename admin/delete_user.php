<?php
require_once '../config/db.php';
require_once 'check_admin.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: users.php");
    exit;
}

$user_id = (int) $_GET['id'];

if ($user_id === (int)$_SESSION['user_id']) {
    header("Location: users.php");
    exit;
}

$sql = "DELETE FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

header("Location: users.php?success=1");
exit;