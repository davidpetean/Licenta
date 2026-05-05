<?php
require_once '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        header("Location: change_password.php?error=empty_fields");
        exit;
    }

    if ($new_password !== $confirm_password) {
        header("Location: change_password.php?error=password_mismatch");
        exit;
    }

    $has_min_length = strlen($new_password) >= 8;
    $has_uppercase = preg_match('/[A-Z]/', $new_password);
    $has_number = preg_match('/[0-9]/', $new_password);
    $has_special = preg_match('/[^a-zA-Z0-9]/', $new_password);

    if (!$has_min_length || !$has_uppercase || !$has_number || !$has_special) {
        header("Location: change_password.php?error=weak_password");
        exit;
    }

    $sql = "SELECT password FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        header("Location: ../logout.php");
        exit;
    }

    $user = $result->fetch_assoc();

    if (!password_verify($current_password, $user['password'])) {
        header("Location: change_password.php?error=wrong_current_password");
        exit;
    }

    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    $update_sql = "UPDATE users SET password = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("si", $hashed_password, $user_id);

    if ($update_stmt->execute()) {
        header("Location: profile.php?success=password_changed");
        exit;
    }

    header("Location: change_password.php?error=unknown");
    exit;
}
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="mb-4">Schimbă parola</h2>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger">
                            <?php
                            if ($_GET['error'] === 'empty_fields') {
                                echo "Completează toate câmpurile.";
                            } elseif ($_GET['error'] === 'password_mismatch') {
                                echo "Parolele noi nu coincid.";
                            } elseif ($_GET['error'] === 'weak_password') {
                                echo "Parola nouă trebuie să aibă minim 8 caractere, o literă mare, o cifră și un caracter special.";
                            } elseif ($_GET['error'] === 'wrong_current_password') {
                                echo "Parola actuală este incorectă.";
                            } else {
                                echo "A apărut o eroare. Încearcă din nou.";
                            }
                            ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Parola actuală *</label>
                            <div class="input-group">
                                <input type="password" name="current_password" id="current_password" class="form-control" required>
                                <button type="button" class="btn btn-light border" onclick="togglePassword('current_password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Parola nouă *</label>
                            <div class="input-group">
                                <input type="password" name="new_password" id="password" class="form-control" required onkeyup="validatePassword()">
                                <button type="button" class="btn btn-light border" onclick="togglePassword('password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>

                            <div class="form-text mt-2">
                                Parola trebuie să conțină:
                                <ul class="mb-0 ps-3 mt-1">
                                    <li id="length-rule" class="text-danger">Minim 8 caractere</li>
                                    <li id="upper-rule" class="text-danger">Cel puțin o literă mare</li>
                                    <li id="number-rule" class="text-danger">Cel puțin o cifră</li>
                                    <li id="special-rule" class="text-danger">Cel puțin un caracter special</li>
                                </ul>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirmă parola nouă *</label>
                            <div class="input-group">
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                                <button type="button" class="btn btn-light border" onclick="togglePassword('confirm_password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-dark">Schimbă parola</button>
                            <a href="profile.php" class="btn btn-outline-secondary">Anulează</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
