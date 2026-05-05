<?php
require_once '../config/db.php';

/** @var mysqli $conn */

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

$images = [];
while ($img = $images_result->fetch_assoc()) {
    $images[] = $img['image'];
}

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

        <div class="row g-4">
            <div class="col-lg-6">
                <?php if (!empty($images)): ?>
                    <div id="carImagesCarousel" class="carousel slide shadow-sm rounded overflow-hidden" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <?php foreach ($images as $index => $image): ?>
                                <button type="button"
                                        data-bs-target="#carImagesCarousel"
                                        data-bs-slide-to="<?php echo $index; ?>"
                                        class="<?php echo $index === 0 ? 'active' : ''; ?>"
                                        <?php echo $index === 0 ? 'aria-current="true"' : ''; ?>>
                                </button>
                            <?php endforeach; ?>
                        </div>

                        <div class="carousel-inner">
                            <?php foreach ($images as $index => $image): ?>
                                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                    <img src="/car-rental-platform/uploads/<?php echo htmlspecialchars($image); ?>"
                                         class="d-block w-100"
                                         style="height:400px; object-fit:cover;">
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if (count($images) > 1): ?>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carImagesCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>

                            <button class="carousel-control-next" type="button" data-bs-target="#carImagesCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <img src="https://via.placeholder.com/600x400" class="img-fluid rounded shadow-sm">
                <?php endif; ?>
            </div>

            <div class="col-lg-6">
                <h2><?php echo htmlspecialchars($car['brand'] . " " . $car['model']); ?></h2>

                <p><strong>Rating:</strong>
                    <?php echo number_format($review_stats['average_rating'] ?? 0, 1); ?> / 5
                </p>

                <p><strong>An:</strong> <?php echo $car['year']; ?></p>
                <p><strong>Oraș:</strong> <?php echo htmlspecialchars($car['city']); ?></p>

                <h4 class="text-primary">
                    <?php echo number_format($car['price_per_day'], 2); ?> RON / zi
                </h4>

                <p><?php echo nl2br(htmlspecialchars($car['description'])); ?></p>

                <div class="d-flex gap-2 mt-3">

                    <a href="../bookings/create.php?car_id=<?php echo $car['id']; ?>" class="btn btn-dark">
                        Rezervă
                    </a>

                    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $car['user_id']): ?>
                        <a href="../chat/start.php?car_id=<?php echo $car['id']; ?>" class="btn btn-primary">
                            Contactează proprietarul
                        </a>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="../favorites/toggle.php?car_id=<?php echo $car['id']; ?>" class="btn btn-outline-danger">
                            <?php echo $is_favorite ? 'Unfavorite' : 'Favorite'; ?>
                        </a>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <h3>Review-uri</h3>

        <?php while ($review = $reviews_result->fetch_assoc()): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <strong><?php echo htmlspecialchars($review['full_name']); ?></strong>
                    <span class="badge bg-dark"><?php echo $review['rating']; ?>/5</span>
                    <p><?php echo htmlspecialchars($review['comment']); ?></p>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

<?php include '../includes/footer.php'; ?>