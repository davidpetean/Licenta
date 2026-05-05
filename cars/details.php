<?php
require_once '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$car_id = (int) $_GET['id'];

$sql = "SELECT cars.*, users.full_name 
        FROM cars 
        JOIN users ON cars.user_id = users.id 
        WHERE cars.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $car_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: list.php");
    exit;
}

$car = $result->fetch_assoc();

$img_sql = "SELECT image FROM car_images WHERE car_id = ?";
$img_stmt = $conn->prepare($img_sql);
$img_stmt->bind_param("i", $car_id);
$img_stmt->execute();
$images_result = $img_stmt->get_result();

$avg_sql = "SELECT AVG(rating) AS average_rating, COUNT(*) AS total_reviews
            FROM reviews
            WHERE car_id = ?";
$avg_stmt = $conn->prepare($avg_sql);
$avg_stmt->bind_param("i", $car_id);
$avg_stmt->execute();
$avg_result = $avg_stmt->get_result();
$review_stats = $avg_result->fetch_assoc();

$reviews_sql = "SELECT reviews.*, users.full_name
                FROM reviews
                JOIN users ON reviews.reviewer_id = users.id
                WHERE reviews.car_id = ?
                ORDER BY reviews.created_at DESC";

$reviews_stmt = $conn->prepare($reviews_sql);
$reviews_stmt->bind_param("i", $car_id);
$reviews_stmt->execute();
$reviews_result = $reviews_stmt->get_result();

$is_favorite = false;

if (isset($_SESSION['user_id'])) {
    $fav_sql = "SELECT id FROM favorites WHERE user_id = ? AND car_id = ?";
    $fav_stmt = $conn->prepare($fav_sql);
    $fav_stmt->bind_param("ii", $_SESSION['user_id'], $car['id']);
    $fav_stmt->execute();
    $fav_result = $fav_stmt->get_result();
    $is_favorite = $fav_result->num_rows > 0;
}
?>

    <div class="container my-5">

        <?php if (isset($_GET['error']) && $_GET['error'] === 'own_car'): ?>
            <div class="alert alert-danger">
                Nu poți rezerva propria mașină.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['success']) && $_GET['success'] === 'review_added'): ?>
            <div class="alert alert-success">
                Review-ul a fost adăugat cu succes.
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-6">
                <?php if ($images_result->num_rows > 0): ?>
                    <?php while ($img = $images_result->fetch_assoc()): ?>
                        <img src="/car-rental-platform/uploads/<?php echo htmlspecialchars($img['image']); ?>" class="img-fluid mb-3 rounded shadow-sm">
                    <?php endwhile; ?>
                <?php else: ?>
                    <img src="https://via.placeholder.com/600x400" class="img-fluid rounded shadow-sm">
                <?php endif; ?>
            </div>

            <div class="col-lg-6">
                <h2 class="mb-3">
                    <?php echo htmlspecialchars($car['brand'] . " " . $car['model']); ?>
                </h2>

                <?php if ((int)$review_stats['total_reviews'] > 0): ?>
                    <p class="mb-3">
                        <strong>Rating mediu:</strong>
                        <?php echo number_format($review_stats['average_rating'], 1); ?> / 5
                        <span class="text-muted">
                        (<?php echo $review_stats['total_reviews']; ?> review-uri)
                    </span>
                    </p>
                <?php else: ?>
                    <p class="text-muted">Această mașină nu are încă review-uri.</p>
                <?php endif; ?>

                <p><strong>An:</strong> <?php echo htmlspecialchars((string)$car['year']); ?></p>
                <p><strong>Combustibil:</strong> <?php echo htmlspecialchars($car['fuel_type']); ?></p>
                <p><strong>Transmisie:</strong> <?php echo htmlspecialchars($car['transmission']); ?></p>
                <p><strong>Locuri:</strong> <?php echo htmlspecialchars((string)$car['seats']); ?></p>
                <p><strong>Oraș:</strong> <?php echo htmlspecialchars($car['city']); ?></p>
                <p><strong>Proprietar:</strong> <?php echo htmlspecialchars($car['full_name']); ?></p>

                <h4 class="text-primary my-3">
                    <?php echo number_format($car['price_per_day'], 2); ?> RON / zi
                </h4>

                <p>
                    <?php echo nl2br(htmlspecialchars($car['description'])); ?>
                </p>

                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="../bookings/create.php?car_id=<?php echo $car['id']; ?>" class="btn btn-dark">
                        Rezervă această mașină
                    </a>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="../favorites/toggle.php?car_id=<?php echo $car['id']; ?>" class="btn btn-outline-danger">
                            <?php echo $is_favorite ? 'Elimină din favorite' : 'Adaugă la favorite'; ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <h3 class="mb-4">Review-uri</h3>

        <?php if ((int)$review_stats['total_reviews'] > 0): ?>
            <?php while ($review = $reviews_result->fetch_assoc()): ?>
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <strong><?php echo htmlspecialchars($review['full_name']); ?></strong>
                            <span class="badge bg-dark"><?php echo htmlspecialchars((string)$review['rating']); ?> / 5</span>
                        </div>

                        <p class="mt-3 mb-1">
                            <?php echo nl2br(htmlspecialchars($review['comment'])); ?>
                        </p>

                        <small class="text-muted">
                            <?php echo htmlspecialchars($review['created_at']); ?>
                        </small>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="alert alert-info">
                Această mașină nu are încă review-uri.
            </div>
        <?php endif; ?>
    </div>

<?php include '../includes/footer.php'; ?>