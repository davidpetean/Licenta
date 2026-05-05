<?php
require_once '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['booking_id']) || !is_numeric($_GET['booking_id'])) {
    header("Location: ../bookings/my_bookings.php");
    exit;
}

$booking_id = (int) $_GET['booking_id'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT bookings.*, cars.brand, cars.model
        FROM bookings
        JOIN cars ON bookings.car_id = cars.id
        WHERE bookings.id = ?
        AND bookings.renter_id = ?
        AND bookings.status IN ('approved', 'completed')";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: ../bookings/my_bookings.php");
    exit;
}

$booking = $result->fetch_assoc();

$check_sql = "SELECT id FROM reviews WHERE booking_id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("i", $booking_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    header("Location: ../bookings/my_bookings.php?error=review_exists");
    exit;
}
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="mb-4">Adaugă review</h2>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger">
                            <?php
                            if ($_GET['error'] === 'empty_fields') {
                                echo "Completează toate câmpurile obligatorii.";
                            } elseif ($_GET['error'] === 'invalid_rating') {
                                echo "Ratingul trebuie să fie între 1 și 5.";
                            } else {
                                echo "A apărut o eroare. Încearcă din nou.";
                            }
                            ?>
                        </div>
                    <?php endif; ?>

                    <p class="mb-4">
                        Mașină:
                        <strong><?php echo htmlspecialchars($booking['brand'] . ' ' . $booking['model']); ?></strong>
                    </p>

                    <form action="add_process.php" method="POST">
                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                        <input type="hidden" name="car_id" value="<?php echo $booking['car_id']; ?>">

                        <div class="mb-3">
                            <label class="form-label">Rating *</label>
                            <select name="rating" class="form-select" required>
                                <option value="">Selectează rating</option>
                                <option value="5">5 - Excelent</option>
                                <option value="4">4 - Foarte bun</option>
                                <option value="3">3 - Bun</option>
                                <option value="2">2 - Slab</option>
                                <option value="1">1 - Foarte slab</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Comentariu *</label>
                            <textarea name="comment" class="form-control" rows="4" required></textarea>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-dark">Salvează review</button>
                            <a href="../bookings/my_bookings.php" class="btn btn-outline-secondary">Anulează</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
