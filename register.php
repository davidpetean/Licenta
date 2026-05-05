<?php
include 'includes/header.php';
include 'includes/navbar.php';
?>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h2 class="text-center mb-4">Creare cont</h2>

                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger">
                                <?php
                                if ($_GET['error'] === 'empty_fields') {
                                    echo "Te rugăm să completezi toate câmpurile obligatorii.";
                                } elseif ($_GET['error'] === 'email_exists') {
                                    echo "Există deja un cont cu acest email.";
                                } elseif ($_GET['error'] === 'password_mismatch') {
                                    echo "Parolele nu coincid.";
                                } elseif ($_GET['error'] === 'weak_password') {
                                    echo "Parola trebuie să aibă minim 8 caractere și să conțină cel puțin o literă mare, o cifră și un caracter special.";
                                } else {
                                    echo "A apărut o eroare. Încearcă din nou.";
                                }
                                ?>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_GET['success']) && $_GET['success'] === '1'): ?>
                            <div class="alert alert-success">
                                Contul a fost creat cu succes. Acum te poți autentifica.
                            </div>
                        <?php endif; ?>

                        <form action="auth/register_process.php" method="POST">
                            <div class="mb-3">
                                <label for="full_name" class="form-label">Nume complet *</label>
                                <input type="text" class="form-control" id="full_name" name="full_name" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Telefon</label>
                                <input type="text" class="form-control" id="phone" name="phone">
                            </div>

                            <div class="mb-3">
                                <label for="city" class="form-label">Oraș</label>
                                <input type="text" class="form-control" id="city" name="city">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Parolă *</label>
                                <div class="input-group">
                                    <input
                                        type="password"
                                        class="form-control"
                                        id="password"
                                        name="password"
                                        required
                                        onkeyup="validatePassword()"
                                    >
                                    <button
                                        type="button"
                                        class="btn btn-light border"
                                        onclick="togglePassword('password', this)"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>

                                <div id="passwordHelp" class="form-text mt-2">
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
                                <label for="confirm_password" class="form-label">Confirmă parola *</label>
                                <div class="input-group">
                                    <input
                                        type="password"
                                        class="form-control"
                                        id="confirm_password"
                                        name="confirm_password"
                                        required
                                    >
                                    <button
                                        type="button"
                                        class="btn btn-light border"
                                        onclick="togglePassword('confirm_password', this)"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-dark w-100">Înregistrează-te</button>
                        </form>

                        <p class="text-center mt-3 mb-0">
                            Ai deja cont?
                            <a href="login.php">Autentifică-te</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>