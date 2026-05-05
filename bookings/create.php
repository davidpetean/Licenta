<?php
require_once '../config/db.php';

/** @var mysqli $conn */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

include '../includes/header.php';
include '../includes/navbar.php';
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
                } elseif ($_GET['error'] === 'invalid_payment_method') {
                    echo "Metoda de plată selectată nu este validă.";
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

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between text-center booking-stepper">
                    <div class="step-indicator active" data-step="1">
                        <div class="step-number">1</div>
                        <div class="step-label">Perioadă</div>
                    </div>

                    <div class="step-line"></div>

                    <div class="step-indicator" data-step="2">
                        <div class="step-number">2</div>
                        <div class="step-label">Date și opționale</div>
                    </div>

                    <div class="step-line"></div>

                    <div class="step-indicator" data-step="3">
                        <div class="step-number">3</div>
                        <div class="step-label">Plată</div>
                    </div>

                    <div class="step-line"></div>

                    <div class="step-indicator" data-step="4">
                        <div class="step-number">4</div>
                        <div class="step-label">Confirmare</div>
                    </div>
                </div>
            </div>
        </div>

        <form action="create_process.php" method="POST" id="bookingForm">
            <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
            <input type="hidden" id="price_per_day" value="<?php echo $car['price_per_day']; ?>">

            <div class="booking-step" data-step="1">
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

                        <div class="alert alert-danger d-none" id="step1_error">
                            Selectează un interval valid.
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-dark" onclick="nextBookingStep()">
                                Continuă
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="booking-step d-none" data-step="2">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-dark text-white">
                        Pasul 2: Date client și servicii opționale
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

                        <h5 class="mt-4 mb-3">Servicii opționale</h5>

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
                                                        data-name="<?php echo htmlspecialchars($option['name']); ?>"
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

                        <div class="alert alert-danger d-none" id="step2_error">
                            Completează numărul de telefon.
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" onclick="previousBookingStep()">
                                Înapoi
                            </button>

                            <button type="button" class="btn btn-dark" onclick="nextBookingStep()">
                                Continuă
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="booking-step d-none" data-step="3">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-dark text-white">
                        Pasul 3: Metodă de plată
                    </div>

                    <div class="card-body">
                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Alege metoda de plată *</label>
                            <select name="payment_method" id="payment_method" class="form-select" required>
                                <option value="">Selectează metoda de plată</option>
                                <option value="cash">Cash la preluare</option>
                                <option value="card">Card bancar</option>
                                <option value="bank_transfer">Transfer bancar</option>
                                <option value="crypto">Crypto</option>
                                <option value="digital_wallet">Revolut / Portofel digital</option>
                            </select>
                        </div>

                        <div class="alert alert-info">
                            Această aplicație simulează procesul de plată. Nu se efectuează tranzacții reale.
                        </div>

                        <div class="alert alert-danger d-none" id="step3_error">
                            Selectează o metodă de plată.
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" onclick="previousBookingStep()">
                                Înapoi
                            </button>

                            <button type="button" class="btn btn-dark" onclick="nextBookingStep()">
                                Continuă
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="booking-step d-none" data-step="4">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-dark text-white">
                        Pasul 4: Confirmare rezervare
                    </div>

                    <div class="card-body">
                        <h5 class="mb-3">Sumar rezervare</h5>

                        <p><strong>Mașină:</strong> <?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></p>
                        <p><strong>Perioadă:</strong> <span id="summary_dates">-</span></p>
                        <p><strong>Telefon:</strong> <span id="summary_phone">-</span></p>
                        <p><strong>Observații:</strong> <span id="summary_notes">-</span></p>
                        <p><strong>Metodă de plată:</strong> <span id="summary_payment_method">-</span></p>

                        <hr>

                        <p><strong>Opționale selectate:</strong></p>
                        <ul id="summary_options" class="ps-3">
                            <li class="text-muted">Nu ai selectat opționale.</li>
                        </ul>

                        <hr>

                        <p><strong>Cost mașină:</strong> <span id="car_price_summary">0.00 RON</span></p>
                        <p><strong>Cost opționale:</strong> <span id="options_price_summary">0.00 RON</span></p>
                        <h4><strong>Total final:</strong> <span id="final_price_summary">0.00 RON</span></h4>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-secondary" onclick="previousBookingStep()">
                                Înapoi
                            </button>

                            <button type="submit" class="btn btn-dark">
                                Trimite cererea de rezervare
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

<?php include '../includes/footer.php'; ?>