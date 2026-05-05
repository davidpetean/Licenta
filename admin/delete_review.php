<?php
require_once '../config/db.php';
require_once 'check_admin.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: reviews.php");
    exit;
}

$review_id = (int) $_GET['id'];

$sql = "DELETE FROM reviews WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $review_id);
$stmt->execute();

header("Location: reviews.php?success=1");
exit;
