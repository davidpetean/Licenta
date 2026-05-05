<?php
require_once '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: my_cars.php");
    exit;
}

$car_id = (int) $_GET['id'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM cars WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $car_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: my_cars.php");
    exit;
}

$car = $result->fetch_assoc();
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="mb-4 text-center">Editează mașina</h2>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger">
                            <?php
                            if ($_GET['error'] === 'empty_fields') {
                                echo "Te rugăm să completezi toate câmpurile obligatorii.";
                            } elseif ($_GET['error'] === 'invalid_values') {
                                echo "Te rugăm să introduci valori valide pentru an și preț.";
                            } else {
                                echo "A apărut o eroare. Încearcă din nou.";
                            }
                            ?>
                        </div>
                    <?php endif; ?>

                    <form action="edit_process.php" method="POST">
                        <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Marcă *</label>
                                <input type="text" name="brand" class="form-control" value="<?php echo htmlspecialchars($car['brand']); ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Model *</label>
                                <input type="text" name="model" class="form-control" value="<?php echo htmlspecialchars($car['model']); ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">An fabricație *</label>
                                <input type="number" name="year" class="form-control" min="1990" max="2035" value="<?php echo $car['year']; ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Combustibil</label>
                                <select name="fuel_type" class="form-select">
                                    <option value="">Selectează</option>
                                    <option value="Benzină" <?php echo $car['fuel_type'] === 'Benzină' ? 'selected' : ''; ?>>Benzină</option>
                                    <option value="Motorină" <?php echo $car['fuel_type'] === 'Motorină' ? 'selected' : ''; ?>>Motorină</option>
                                    <option value="Hibrid" <?php echo $car['fuel_type'] === 'Hibrid' ? 'selected' : ''; ?>>Hibrid</option>
                                    <option value="Electric" <?php echo $car['fuel_type'] === 'Electric' ? 'selected' : ''; ?>>Electric</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Transmisie</label>
                                <select name="transmission" class="form-select">
                                    <option value="">Selectează</option>
                                    <option value="Manuală" <?php echo $car['transmission'] === 'Manuală' ? 'selected' : ''; ?>>Manuală</option>
                                    <option value="Automată" <?php echo $car['transmission'] === 'Automată' ? 'selected' : ''; ?>>Automată</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Număr locuri</label>
                                <input type="number" name="seats" class="form-control" min="1" max="9" value="<?php echo htmlspecialchars((string)$car['seats']); ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Preț / zi (RON) *</label>
                                <input type="number" step="0.01" min="0" name="price_per_day" class="form-control" value="<?php echo $car['price_per_day']; ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Oraș</label>
                                <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($car['city']); ?>">
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Descriere</label>
                                <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($car['description']); ?></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">Salvează modificările</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
