<?php
require_once '../config/db.php';
require_once 'check_admin.php';
include '../includes/header.php';
include '../includes/navbar.php';

$users_count = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$cars_count = $conn->query("SELECT COUNT(*) AS total FROM cars")->fetch_assoc()['total'];
$bookings_count = $conn->query("SELECT COUNT(*) AS total FROM bookings")->fetch_assoc()['total'];
$reviews_count = $conn->query("SELECT COUNT(*) AS total FROM reviews")->fetch_assoc()['total'];
?>

<div class="container my-5">
    <h2 class="mb-4">Panou administrator</h2>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Utilizatori</h5>
                    <h3><?php echo $users_count; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Mașini</h5>
                    <h3><?php echo $cars_count; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Rezervări</h5>
                    <h3><?php echo $bookings_count; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Review-uri</h5>
                    <h3><?php echo $reviews_count; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="users.php" class="btn btn-dark">Gestionare utilizatori</a>
        <a href="cars.php" class="btn btn-outline-dark">Gestionare mașini</a>
        <a href="bookings.php" class="btn btn-outline-primary">Gestionare rezervări</a>
        <a href="reviews.php" class="btn btn-outline-secondary">Gestionare review-uri</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
