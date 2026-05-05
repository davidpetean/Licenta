<?php
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="text-center mb-4">Autentificare</h2>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger">
                            <?php
                            if ($_GET['error'] === 'empty_fields') {
                                echo "Completează toate câmpurile.";
                            } elseif ($_GET['error'] === 'invalid_credentials') {
                                echo "Email sau parolă greșită.";
                            } else {
                                echo "A apărut o eroare.";
                            }
                            ?>
                        </div>
                    <?php endif; ?>

                    <form action="auth/login_process.php" method="POST">
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Parolă</label>
                            <div class="input-group">
                                <input type="password" name="password" id="login_password" class="form-control" required>
                                <button type="button" class="btn btn-light border" onclick="togglePassword('login_password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">Login</button>
                    </form>

                    <p class="text-center mt-3">
                        Nu ai cont?
                        <a href="register.php">Înregistrează-te</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
