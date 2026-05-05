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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: inbox.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$conversation_id = (int) ($_POST['conversation_id'] ?? 0);
$message = trim($_POST['message'] ?? '');

if (empty($conversation_id) || empty($message)) {
    header("Location: inbox.php");
    exit;
}

$check_sql = "SELECT * FROM conversations 
              WHERE id = ? 
              AND (owner_id = ? OR renter_id = ?)";

$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("iii", $conversation_id, $user_id, $user_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    header("Location: inbox.php");
    exit;
}

$conversation = $check_result->fetch_assoc();

$insert_sql = "INSERT INTO messages (conversation_id, sender_id, message)
               VALUES (?, ?, ?)";

$insert_stmt = $conn->prepare($insert_sql);
$insert_stmt->bind_param("iis", $conversation_id, $user_id, $message);
$insert_stmt->execute();

$receiver_id = $conversation['owner_id'] == $user_id
    ? $conversation['renter_id']
    : $conversation['owner_id'];

$notification_title = "Mesaj nou";
$notification_message = "Ai primit un mesaj nou în chat.";
$notification_link = "/car-rental-platform/chat/conversation.php?id=" . $conversation_id;

$notification_sql = "INSERT INTO notifications (user_id, title, message, link)
                     VALUES (?, ?, ?, ?)";

$notification_stmt = $conn->prepare($notification_sql);
$notification_stmt->bind_param(
    "isss",
    $receiver_id,
    $notification_title,
    $notification_message,
    $notification_link
);
$notification_stmt->execute();

header("Location: conversation.php?id=$conversation_id");
exit;
