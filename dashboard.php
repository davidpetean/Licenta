<?php
include 'includes/header.php';
include 'includes/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

    <div class="container my-5">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h2 class="mb-3">
                            Bine ai venit, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
                        </h2>

                        <p class="text-muted mb-4">
                            Acesta este dashboard-ul tău. De aici poți gestiona mașinile, rezervările și datele contului.
                        </p>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="cars/add.php" class="btn btn-dark">Adaugă o mașină</a>
                            <a href="cars/list.php" class="btn btn-outline-dark">Vezi mașinile</a>
                            <a href="cars/my_cars.php" class="btn btn-outline-secondary">Mașinile mele</a>
                            <a href="bookings/my_bookings.php" class="btn btn-outline-primary">Rezervările mele</a>
                            <a href="bookings/received_bookings.php" class="btn btn-outline-success">Cererile primite</a>
                            <a href="user/profile.php" class="btn btn-outline-info">Profilul meu</a>
                            <a href="favorites/index.php" class="btn btn-outline-warning">Favoritele mele</a>

                            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                                <a href="admin/index.php" class="btn btn-warning">Admin Panel</a>
                            <?php endif; ?>

                            <a href="logout.php" class="btn btn-outline-danger">Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>