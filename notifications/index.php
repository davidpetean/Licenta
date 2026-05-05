<?php
require_once '../config/db.php';

/** @var mysqli $conn */

include '../includes/header.php';
include '../includes/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$update_sql = "UPDATE notifications SET is_read = 1 WHERE user_id = ?";
$update_stmt = $conn->prepare($update_sql);
$update_stmt->bind_param("i", $user_id);
$update_stmt->execute();

$sql = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container my-5">
    <h2 class="mb-4">Notificările mele</h2>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($notification = $result->fetch_assoc()): ?>
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <h5><?php echo htmlspecialchars($notification['title']); ?></h5>
                    <p class="mb-2"><?php echo htmlspecialchars($notification['message']); ?></p>
                    <small class="text-muted"><?php echo htmlspecialchars($notification['created_at']); ?></small>

                    <?php if (!empty($notification['link'])): ?>
                        <div class="mt-3">
                            <a href="<?php echo htmlspecialchars($notification['link']); ?>" class="btn btn-sm btn-dark">
                                Vezi detalii
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info">
            Nu ai notificări.
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
