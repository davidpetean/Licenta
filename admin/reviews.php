<?php
require_once '../config/db.php';
require_once 'check_admin.php';
include '../includes/header.php';
include '../includes/navbar.php';

$sql = "SELECT reviews.*, users.full_name, cars.brand, cars.model
        FROM reviews
        JOIN users ON reviews.reviewer_id = users.id
        JOIN cars ON reviews.car_id = cars.id
        ORDER BY reviews.created_at DESC";

$result = $conn->query($sql);
?>

<div class="container my-5">
    <h2 class="mb-4">Gestionare review-uri</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Review-ul a fost șters.</div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white shadow-sm align-middle">
            <thead class="table-dark">
            <tr>
                <th>Mașină</th>
                <th>Utilizator</th>
                <th>Rating</th>
                <th>Comentariu</th>
                <th>Creat la</th>
                <th>Acțiuni</th>
            </tr>
            </thead>
            <tbody>
            <?php while ($review = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($review['brand'] . ' ' . $review['model']); ?></td>
                    <td><?php echo htmlspecialchars($review['full_name']); ?></td>
                    <td><?php echo htmlspecialchars((string)$review['rating']); ?> / 5</td>
                    <td><?php echo htmlspecialchars($review['comment']); ?></td>
                    <td><?php echo htmlspecialchars($review['created_at']); ?></td>
                    <td>
                        <a href="delete_review.php?id=<?php echo $review['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Sigur vrei să ștergi acest review?');">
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
