<?php
require_once '../config/db.php';
require_once 'check_admin.php';
include '../includes/header.php';
include '../includes/navbar.php';

$result = $conn->query("SELECT id, full_name, email, phone, city, role, created_at FROM users ORDER BY created_at DESC");
?>

<div class="container my-5">
    <h2 class="mb-4">Gestionare utilizatori</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Operațiunea a fost realizată cu succes.</div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white shadow-sm align-middle">
            <thead class="table-dark">
            <tr>
                <th>Nume</th>
                <th>Email</th>
                <th>Telefon</th>
                <th>Oraș</th>
                <th>Rol</th>
                <th>Creat la</th>
                <th>Acțiuni</th>
            </tr>
            </thead>
            <tbody>
            <?php while ($user = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['phone']); ?></td>
                    <td><?php echo htmlspecialchars($user['city']); ?></td>
                    <td><?php echo htmlspecialchars($user['role']); ?></td>
                    <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                    <td>
                        <?php if ($user['role'] === 'user'): ?>
                            <a href="update_user_role.php?id=<?php echo $user['id']; ?>&role=admin" class="btn btn-sm btn-outline-success">
                                Fă admin
                            </a>
                        <?php else: ?>
                            <a href="update_user_role.php?id=<?php echo $user['id']; ?>&role=user" class="btn btn-sm btn-outline-warning">
                                Fă user
                            </a>
                        <?php endif; ?>

                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                            <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Sigur vrei să ștergi acest utilizator?');">
                                Șterge
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <a href="index.php" class="btn btn-outline-secondary">Înapoi</a>
</div>

<?php include '../includes/footer.php'; ?>
