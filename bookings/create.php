<?php
require_once '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['car_id']) || !is_numeric($_GET['car_id'])) {
    header("Location: ../cars/list.php");
    exit;
}

$car_id = (int) $_GET['car_id'];

$sql = "SELECT cars.*, users.full_name 
        FROM cars
        JOIN users ON cars.user_id = users.id
        WHERE cars.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $car_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: ../cars/list.php");
    exit;
}

$car = $result->fetch_assoc();

if ($car['user_id'] == $_SESSION['user_id']) {
    header("Location: ../cars/details.php?id=" . $car_id . "&error=own_car");
    exit;
}

$options_result = $conn->query("SELECT * FROM booking_options ORDER BY price ASC");
?>

    <div class="container my-5">
        <h2 class="mb-4">Rezervare mașină</h2>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                <?php
                if ($_GET['error'] === 'empty_fields') {
                    echo "Completează toate câmpurile obligatorii.";
                } elseif ($_GET['error'] === 'invalid_dates') {
                    echo "Intervalul selectat nu este valid.";
                } elseif ($_GET['error'] === 'car_unavailable') {
                    echo "Mașina este deja rezervată în perioada selectată.";
                } else {
                    echo "A apărut o eroare. Încearcă din nou.";
                }
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['success']) && $_GET['success'] === '1'): ?>
            <div class="alert alert-success">
                Cererea de rezervare a fost trimisă cu succes.
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h4><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h4>
                <p class="mb-1"><strong>Proprietar:</strong> <?php echo htmlspecialchars($car['full_name']); ?></p>
                <p class="mb-1"><strong>Oraș:</strong> <?php echo htmlspecialchars($car['city']); ?></p>
                <p class="mb-0"><strong>Preț / zi:</strong> <?php echo number_format($car['price_per_day'], 2); ?> RON</p>
            </div>
        </div>

        <form action="create_process.php" method="POST" id="bookingForm">
            <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
            <input type="hidden" id="price_per_day" value="<?php echo $car['price_per_day']; ?>">

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-dark text-white">
                    Pasul 1: Detalii rezervare
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Data început *</label>
                            <input type="date" id="start_date" name="start_date" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">Data sfârșit *</label>
                            <input type="date" id="end_date" name="end_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preț mașină estimat</label>
                        <input type="text" id="car_price_display" class="form-control" readonly placeholder="Se calculează automat">
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-dark text-white">
                    Pasul 2: Date client și opționale
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="client_phone" class="form-label">Telefon client *</label>
                        <input type="text" id="client_phone" name="client_phone" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="client_notes" class="form-label">Observații</label>
                        <textarea id="client_notes" name="client_notes" class="form-control" rows="3" placeholder="Ex: ora aproximativă de preluare, preferințe, detalii suplimentare"></textarea>
                    </div>

                    <h5 class="mt-4 mb-3">Opționale</h5>

                    <?php if ($options_result && $options_result->num_rows > 0): ?>
                        <div class="row">
                            <?php while ($option = $options_result->fetch_assoc()): ?>
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 h-100">
                                        <div class="form-check">
                                            <input
                                                    class="form-check-input booking-option"
                                                    type="checkbox"
                                                    name="options[]"
                                                    value="<?php echo $option['id']; ?>"
                                                    data-price="<?php echo $option['price']; ?>"
                                                    id="option_<?php echo $option['id']; ?>"
                                            >
                                            <label class="form-check-label" for="option_<?php echo $option['id']; ?>">
                                                <strong><?php echo htmlspecialchars($option['name']); ?></strong>
                                                <br>
                                                <span class="text-muted">
                                                <?php echo number_format($option['price'], 2); ?> RON
                                            </span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            Nu există opționale disponibile.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-dark text-white">
                    Pasul 3: Confirmare
                </div>
                <div class="card-body">
                    <p><strong>Cost mașină:</strong> <span id="car_price_summary">0.00 RON</span></p>
                    <p><strong>Cost opționale:</strong> <span id="options_price_summary">0.00 RON</span></p>
                    <h4><strong>Total final:</strong> <span id="final_price_summary">0.00 RON</span></h4>

                    <button type="submit" class="btn btn-dark w-100 mt-3">
                        Trimite cererea de rezervare
                    </button>
                </div>
            </div>
        </form>
    </div>

<?php include '../includes/footer.php'; ?>