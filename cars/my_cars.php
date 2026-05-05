<?php
require_once '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM cars WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container my-5">
    <h2 class="mb-4">Mașinile mele</h2>

    <?php if (isset($_GET['success']) && $_GET['success'] === 'deleted'): ?>
        <div class="alert alert-success">Mașina a fost ștearsă cu succes.</div>
    <?php endif; ?>

    <?php if (isset($_GET['success']) && $_GET['success'] === 'updated'): ?>
        <div class="alert alert-success">Mașina a fost actualizată cu succes.</div>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <div class="row">
            <?php while ($car = $result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <?php
                        $img_sql = "SELECT image FROM car_images WHERE car_id = ? LIMIT 1";
                        $img_stmt = $conn->prepare($img_sql);
                        $img_stmt->bind_param("i", $car['id']);
                        $img_stmt->execute();
                        $img_result = $img_stmt->get_result();
                        $img = $img_result->fetch_assoc();
                        ?>

                        <?php if ($img): ?>
                            <img src="/car-rental-platform/uploads/<?php echo htmlspecialchars($img['image']); ?>" class="card-img-top">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x250" class="card-img-top">
                        <?php endif; ?>

                        <div class="card-body">
                            <h5 class="card-title">
                                <?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?>
                            </h5>
                            <p class="mb-1"><strong>An:</strong> <?php echo $car['year']; ?></p>
                            <p class="mb-1"><strong>Oraș:</strong> <?php echo htmlspecialchars($car['city']); ?></p>
                            <p class="mb-2"><strong>Preț:</strong> <?php echo number_format($car['price_per_day'], 2); ?> RON / zi</p>

                            <div class="d-flex gap-2">
                                <a href="details.php?id=<?php echo $car['id']; ?>" class="btn btn-outline-dark btn-sm">Detalii</a>
                                <a href="edit.php?id=<?php echo $car['id']; ?>" class="btn btn-primary btn-sm">Editează</a>
                                <a href="delete.php?id=<?php echo $car['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Sigur vrei să ștergi această mașină?');">Șterge</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">Nu ai adăugat încă nicio mașină.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
