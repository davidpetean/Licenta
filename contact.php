<?php
include 'includes/header.php';
include 'includes/navbar.php';

$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = true;
}
?>

<div class="container my-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Contact</h1>
        <p class="text-muted">
            Pentru întrebări, sugestii sau suport, completează formularul de mai jos.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            Mesajul a fost trimis cu succes. Aceasta este o simulare pentru proiect.
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nume complet</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Subiect</label>
                            <input type="text" name="subject" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mesaj</label>
                            <textarea name="message" class="form-control" rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-dark">Trimite mesajul</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <h4 class="mb-3">Informații contact</h4>

                    <p class="mb-2"><strong>Email:</strong> support@carrental.local</p>
                    <p class="mb-2"><strong>Telefon:</strong> +40 700 000 000</p>
                    <p class="mb-2"><strong>Program:</strong> Luni - Vineri, 09:00 - 18:00</p>
                    <p class="mb-0"><strong>Locație:</strong> România</p>

                    <hr>

                    <p class="text-muted mb-0">
                        Această pagină este inclusă pentru a oferi aplicației un caracter complet și profesionist,
                        specific unei platforme reale.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
