<?php
require_once '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT full_name, email, phone, city, role, created_at FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: ../logout.php");
    exit;
}

$user = $result->fetch_assoc();
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="mb-4">Profilul meu</h2>

                    <?php if (isset($_GET['success']) && $_GET['success'] === 'updated'): ?>
                        <div class="alert alert-success">
                            Datele contului au fost actualizate.
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['success']) && $_GET['success'] === 'password_changed'): ?>
                        <div class="alert alert-success">
                            Parola a fost schimbată cu succes.
                        </div>
                    <?php endif; ?>

                    <table class="table table-bordered">
                        <tr>
                            <th>Nume</th>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                        </tr>
                        <tr>
                            <th>Telefon</th>
                            <td><?php echo htmlspecialchars($user['phone'] ?: 'Necompletat'); ?></td>
                        </tr>
                        <tr>
                            <th>Oraș</th>
                            <td><?php echo htmlspecialchars($user['city'] ?: 'Necompletat'); ?></td>
                        </tr>
                        <tr>
                            <th>Rol</th>
                            <td><?php echo htmlspecialchars($user['role']); ?></td>
                        </tr>
                        <tr>
                            <th>Cont creat la</th>
                            <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                        </tr>
                    </table>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a href="edit_profile.php" class="btn btn-dark">Editează datele</a>
                        <a href="change_password.php" class="btn btn-outline-dark">Schimbă parola</a>
                        <a href="../dashboard.php" class="btn btn-outline-secondary">Înapoi la dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
