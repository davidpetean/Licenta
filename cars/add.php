<?php
include '../includes/header.php';
include '../includes/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="mb-4 text-center">Adaugă o mașină</h2>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger">
                            <?php
                            if ($_GET['error'] === 'empty_fields') {
                                echo "Te rugăm să completezi toate câmpurile obligatorii.";
                            } elseif ($_GET['error'] === 'invalid_values') {
                                echo "Te rugăm să introduci valori valide pentru an și preț.";
                            } elseif ($_GET['error'] === 'upload_error') {
                                echo "A apărut o problemă la încărcarea imaginilor.";
                            } elseif ($_GET['error'] === 'invalid_image_type') {
                                echo "Poți încărca doar imagini de tip JPG, JPEG, PNG sau WEBP.";
                            } else {
                                echo "A apărut o eroare. Încearcă din nou.";
                            }
                            ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['success']) && $_GET['success'] === '1'): ?>
                        <div class="alert alert-success">
                            Mașina a fost adăugată cu succes.
                        </div>
                    <?php endif; ?>

                    <form action="add_process.php" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="brand" class="form-label">Marcă *</label>
                                <input type="text" id="brand" name="brand" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="model" class="form-label">Model *</label>
                                <input type="text" id="model" name="model" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="year" class="form-label">An fabricație *</label>
                                <input type="number" id="year" name="year" class="form-control" min="1990" max="2035" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="fuel_type" class="form-label">Combustibil</label>
                                <select id="fuel_type" name="fuel_type" class="form-select">
                                    <option value="">Selectează</option>
                                    <option value="Benzină">Benzină</option>
                                    <option value="Motorină">Motorină</option>
                                    <option value="Hibrid">Hibrid</option>
                                    <option value="Electric">Electric</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="transmission" class="form-label">Transmisie</label>
                                <select id="transmission" name="transmission" class="form-select">
                                    <option value="">Selectează</option>
                                    <option value="Manuală">Manuală</option>
                                    <option value="Automată">Automată</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="seats" class="form-label">Număr locuri</label>
                                <input type="number" id="seats" name="seats" class="form-control" min="1" max="9">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="price_per_day" class="form-label">Preț / zi (RON) *</label>
                                <input type="number" id="price_per_day" step="0.01" name="price_per_day" class="form-control" min="0" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label">Oraș</label>
                                <input type="text" id="city" name="city" class="form-control">
                            </div>

                            <div class="col-12 mb-3">
                                <label for="description" class="form-label">Descriere</label>
                                <textarea id="description" name="description" class="form-control" rows="4"></textarea>
                            </div>

                            <div class="col-12 mb-3">
                                <label for="images" class="form-label">Imagini mașină</label>
                                <input type="file" id="images" name="images[]" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/*" multiple>
                                <div class="form-text">
                                    Poți selecta una sau mai multe imagini.
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">Adaugă mașina</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
