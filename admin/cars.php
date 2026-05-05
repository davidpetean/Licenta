<?php
require_once '../config/db.php';
require_once 'check_admin.php';
include '../includes/header.php';
include '../includes/navbar.php';

$sql = "SELECT cars.*, users.full_name
        FROM cars
        JOIN users ON cars.user_id = users.id
        ORDER BY cars.created_at DESC";

$result = $conn->query($sql);
?>

    <div class="container my-5">
        <h2 class="mb-4">Gestionare mașini</h2>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Mașina a fost ștearsă.</div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered table-hover bg-white shadow-sm align-middle">
                <thead class="table-dark">
                <tr>
                    <th>Mașină</th>
                    <th>Proprietar</th>
                    <th>Oraș</th>
                    <th>Preț / zi</th>
                    <th>Creat la</th>
                    <th>Acțiuni</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($car = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></td>
                        <td><?php echo htmlspecialchars($car['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($car['city']); ?></td>
                        <td><?php echo number_format($car['price_per_day'], 2); ?> RON</td>
                        <td><?php echo htmlspecialchars($car['created_at']); ?></td>
                        <td>
                            <a href="../cars/details.php?id=<?php echo $car['id']; ?>" class="btn btn-sm btn-outline-dark">
                                Detalii
                            </a>
                            <a href="delete_car.php?id=<?php echo $car['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Sigur vrei să ștergi această mașină?');">
                                Șterge
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <a href="index.php" class="btn btn-outline-secondary">Înapoi</a>
    </div>

<?php include '../includes/footer.php'; ?>