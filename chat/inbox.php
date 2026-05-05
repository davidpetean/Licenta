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

$user_id = $_SESSION['user_id'];

$sql = "SELECT conversations.*, cars.brand, cars.model,
               owner.full_name AS owner_name,
               renter.full_name AS renter_name,
               (
                   SELECT message
                   FROM messages
                   WHERE messages.conversation_id = conversations.id
                   ORDER BY messages.created_at DESC
                   LIMIT 1
               ) AS last_message,
               (
                   SELECT created_at
                   FROM messages
                   WHERE messages.conversation_id = conversations.id
                   ORDER BY messages.created_at DESC
                   LIMIT 1
               ) AS last_message_date,
               (
                   SELECT COUNT(*)
                   FROM messages
                   WHERE messages.conversation_id = conversations.id
                   AND messages.sender_id != ?
                   AND messages.is_read = 0
               ) AS unread_count
        FROM conversations
        JOIN cars ON conversations.car_id = cars.id
        JOIN users AS owner ON conversations.owner_id = owner.id
        JOIN users AS renter ON conversations.renter_id = renter.id
        WHERE conversations.owner_id = ? OR conversations.renter_id = ?
        ORDER BY COALESCE(last_message_date, conversations.created_at) DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $user_id, $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container my-5">
    <h2 class="mb-4">Mesajele mele</h2>

    <?php if ($result->num_rows > 0): ?>
        <div class="list-group shadow-sm">
            <?php while ($conversation = $result->fetch_assoc()): ?>
                <?php
                $other_user = $conversation['owner_id'] == $user_id
                    ? $conversation['renter_name']
                    : $conversation['owner_name'];
                ?>

                <a href="conversation.php?id=<?php echo $conversation['id']; ?>" class="list-group-item list-group-item-action">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">
                                <?php echo htmlspecialchars($conversation['brand'] . ' ' . $conversation['model']); ?>
                            </h5>

                            <p class="mb-1">
                                Conversație cu:
                                <strong><?php echo htmlspecialchars($other_user); ?></strong>
                            </p>

                            <small class="text-muted">
                                <?php echo htmlspecialchars($conversation['last_message'] ?? 'Nu există încă mesaje.'); ?>
                            </small>
                        </div>

                        <div class="text-end">
                            <?php if ((int)$conversation['unread_count'] > 0): ?>
                                <span class="badge bg-danger mb-2">
                                    <?php echo (int)$conversation['unread_count']; ?> nou
                                </span>
                                <br>
                            <?php endif; ?>

                            <small class="text-muted">
                                <?php echo htmlspecialchars($conversation['last_message_date'] ?? $conversation['created_at']); ?>
                            </small>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            Nu ai încă nicio conversație.
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
