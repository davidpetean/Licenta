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

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: inbox.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$conversation_id = (int) $_GET['id'];

$sql = "SELECT conversations.*, cars.brand, cars.model, cars.id AS car_id,
               owner.full_name AS owner_name,
               renter.full_name AS renter_name
        FROM conversations
        JOIN cars ON conversations.car_id = cars.id
        JOIN users AS owner ON conversations.owner_id = owner.id
        JOIN users AS renter ON conversations.renter_id = renter.id
        WHERE conversations.id = ?
        AND (conversations.owner_id = ? OR conversations.renter_id = ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $conversation_id, $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: inbox.php");
    exit;
}

$conversation = $result->fetch_assoc();

include '../includes/header.php';
include '../includes/navbar.php';
?>

    <div class="container my-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <div>
                    <strong>Chat pentru <?php echo htmlspecialchars($conversation['brand'] . ' ' . $conversation['model']); ?></strong>
                    <br>
                    <small>
                        Proprietar: <?php echo htmlspecialchars($conversation['owner_name']); ?> |
                        Client: <?php echo htmlspecialchars($conversation['renter_name']); ?>
                    </small>
                </div>

                <a href="../cars/details.php?id=<?php echo $conversation['car_id']; ?>" class="btn btn-sm btn-outline-light">
                    Vezi mașina
                </a>
            </div>

            <div
                id="chatMessages"
                class="card-body bg-light"
                data-conversation-id="<?php echo $conversation_id; ?>"
                style="height: 430px; overflow-y: auto;">
                <div class="text-center text-muted">
                    Se încarcă mesajele...
                </div>
            </div>

            <div class="card-footer">
                <form action="send.php" method="POST" id="chatForm">
                    <input type="hidden" name="conversation_id" id="conversation_id" value="<?php echo $conversation_id; ?>">

                    <div class="input-group">
                        <textarea name="message" id="chatMessageInput" class="form-control" rows="2" placeholder="Scrie un mesaj..." required></textarea>
                        <button type="submit" class="btn btn-dark">
                            Trimite
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <a href="inbox.php" class="btn btn-outline-secondary mt-3">Înapoi la inbox</a>
    </div>

<?php include '../includes/footer.php'; ?>