<?php
require_once '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT cars.*, users.full_name
        FROM favorites
        JOIN cars ON favorites.car_id = cars.id
        JOIN users ON cars.user_id = users.id
        WHERE favorites.user_id = ?
        ORDER BY favorites.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container my-5">
    <h2 class="mb-4">Mașinile favorite</h2>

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

                            <p class="mb-1"><strong>An:</strong> <?php echo htmlspecialchars((string)$car['year']); ?></p>
                            <p class="mb-1"><strong>Oraș:</strong> <?php echo htmlspecialchars($car['city']); ?></p>
                            <p class="mb-1"><strong>Proprietar:</strong> <?php echo htmlspecialchars($car['full_name']); ?></p>

                            <h6 class="text-primary">
                                <?php echo number_format($car['price_per_day'], 2); ?> RON / zi
                            </h6>

                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <a href="../cars/details.php?id=<?php echo $car['id']; ?>" class="btn btn-dark btn-sm">
                                    Vezi detalii
                                </a>

                                <a href="toggle.php?car_id=<?php echo $car['id']; ?>" class="btn btn-outline-danger btn-sm">
                                    Elimină din favorite
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            Nu ai adăugat încă mașini la favorite.
        </div>
    <?php endif; ?>

    <a href="../cars/list.php" class="btn btn-outline-secondary mt-3">Înapoi la mașini</a>
</div>

<?php include '../includes/footer.php'; ?>
