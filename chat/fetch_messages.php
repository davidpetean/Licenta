<?php
require_once '../config/db.php';

/** @var mysqli $conn */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    exit;
}

if (!isset($_GET['conversation_id']) || !is_numeric($_GET['conversation_id'])) {
    exit;
}

$user_id = $_SESSION['user_id'];
$conversation_id = (int) $_GET['conversation_id'];

$check_sql = "SELECT id FROM conversations
              WHERE id = ?
              AND (owner_id = ? OR renter_id = ?)";

$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("iii", $conversation_id, $user_id, $user_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    exit;
}

$update_sql = "UPDATE messages SET is_read = 1
               WHERE conversation_id = ? AND sender_id != ?";
$update_stmt = $conn->prepare($update_sql);
$update_stmt->bind_param("ii", $conversation_id, $user_id);
$update_stmt->execute();

$messages_sql = "SELECT messages.*, users.full_name
                 FROM messages
                 JOIN users ON messages.sender_id = users.id
                 WHERE messages.conversation_id = ?
                 ORDER BY messages.created_at ASC";

$messages_stmt = $conn->prepare($messages_sql);
$messages_stmt->bind_param("i", $conversation_id);
$messages_stmt->execute();
$messages_result = $messages_stmt->get_result();

if ($messages_result->num_rows === 0): ?>
    <div class="alert alert-info mb-0">
        Nu există încă mesaje în această conversație.
    </div>
<?php endif; ?>

<?php while ($message = $messages_result->fetch_assoc()): ?>
    <?php $is_mine = $message['sender_id'] == $user_id; ?>

    <div class="d-flex mb-3 <?php echo $is_mine ? 'justify-content-end' : 'justify-content-start'; ?>">
        <div class="p-3 rounded shadow-sm <?php echo $is_mine ? 'bg-dark text-white' : 'bg-white'; ?>" style="max-width: 70%;">
            <div class="small mb-1 <?php echo $is_mine ? 'text-light' : 'text-muted'; ?>">
                <?php echo htmlspecialchars($message['full_name']); ?>
            </div>

            <div>
                <?php echo nl2br(htmlspecialchars($message['message'])); ?>
            </div>

            <div class="small mt-2 <?php echo $is_mine ? 'text-light' : 'text-muted'; ?>">
                <?php echo htmlspecialchars($message['created_at']); ?>
            </div>
        </div>
    </div>
<?php endwhile; ?>
