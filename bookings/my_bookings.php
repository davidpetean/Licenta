<?php
require_once '../config/db.php';

/** @var mysqli $conn */

include '../includes/header.php';
include '../includes/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$payment_labels = [
        'cash' => 'Cash la preluare',
        'card' => 'Card bancar',
        'bank_transfer' => 'Transfer bancar',
        'crypto' => 'Crypto',
        'digital_wallet' => 'Revolut / Portofel digital'
];

$payment_status_labels = [
        'unpaid' => 'Neplătit',
        'pending' => 'În așteptare',
        'paid' => 'Plătit'
];

$sql = "SELECT bookings.*, cars.brand, cars.model, cars.city
        FROM bookings
        JOIN cars ON bookings.car_id = cars.id
        WHERE bookings.renter_id = ?
        ORDER BY bookings.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container my-5">
    <h2 class="mb-4">Rezervările mele</h2>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'review_exists'): ?>
        <div class="alert alert-warning">
            Ai trimis deja un review pentru această rezervare.
        </div>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle bg-white shadow-sm">
                <thead class="table-dark">
                <tr>
                    <th>Mașină</th>
                    <th>Oraș</th>
                    <th>Perioadă</th>
                    <th>Telefon</th>
                    <th>Cost mașină</th>
                    <th>Opționale</th>
                    <th>Total final</th>
                    <th>Plată</th>
                    <th>Status</th>
                    <th>Review</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($booking = $result->fetch_assoc()): ?>
                    <?php
                    $options_sql = "SELECT booking_options.name, booking_selected_options.price
                                    FROM booking_selected_options
                                    JOIN booking_options ON booking_selected_options.option_id = booking_options.id
                                    WHERE booking_selected_options.booking_id = ?";
                    $options_stmt = $conn->prepare($options_sql);
                    $options_stmt->bind_param("i", $booking['id']);
                    $options_stmt->execute();
                    $options_result = $options_stmt->get_result();

                    $review_sql = "SELECT id FROM reviews WHERE booking_id = ?";
                    $review_stmt = $conn->prepare($review_sql);
                    $review_stmt->bind_param("i", $booking['id']);
                    $review_stmt->execute();
                    $review_result = $review_stmt->get_result();

                    $display_final_price = !empty($booking['final_price'])
                            ? $booking['final_price']
                            : $booking['total_price'];

                    $payment_method = $booking['payment_method'] ?? '';
                    $payment_status = $booking['payment_status'] ?? 'unpaid';
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($booking['brand'] . ' ' . $booking['model']); ?></td>
                        <td><?php echo htmlspecialchars($booking['city']); ?></td>
                        <td>
                            <?php echo htmlspecialchars($booking['start_date']); ?>
                            <br>
                            <?php echo htmlspecialchars($booking['end_date']); ?>
                        </td>
                        <td><?php echo htmlspecialchars($booking['client_phone'] ?? ''); ?></td>
                        <td><?php echo number_format((float)$booking['total_price'], 2); ?> RON</td>
                        <td>
                            <?php if ($options_result->num_rows > 0): ?>
                                <ul class="mb-0 ps-3">
                                    <?php while ($option = $options_result->fetch_assoc()): ?>
                                        <li>
                                            <?php echo htmlspecialchars($option['name']); ?>
                                            -
                                            <?php echo number_format((float)$option['price'], 2); ?> RON
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                            <?php else: ?>
                                <span class="text-muted">Fără opționale</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?php echo number_format((float)$display_final_price, 2); ?> RON</strong>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($payment_labels[$payment_method] ?? 'Nespecificat'); ?>
                            <br>
                            <?php if ($payment_status === 'paid'): ?>
                                <span class="badge bg-success"><?php echo $payment_status_labels[$payment_status]; ?></span>
                            <?php elseif ($payment_status === 'pending'): ?>
                                <span class="badge bg-warning text-dark"><?php echo $payment_status_labels[$payment_status]; ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?php echo $payment_status_labels[$payment_status] ?? 'Neplătit'; ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($booking['status'] === 'pending'): ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php elseif ($booking['status'] === 'approved'): ?>
                                <span class="badge bg-success">Approved</span>
                            <?php elseif ($booking['status'] === 'rejected'): ?>
                                <span class="badge bg-danger">Rejected</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Completed</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (($booking['status'] === 'approved' || $booking['status'] === 'completed') && $review_result->num_rows === 0): ?>
                                <a href="../reviews/add.php?booking_id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-outline-dark">
                                    Lasă review
                                </a>
                            <?php elseif ($review_result->num_rows > 0): ?>
                                <span class="text-success">Review trimis</span>
                            <?php else: ?>
                                <span class="text-muted">Indisponibil</span>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <?php if (!empty($booking['client_notes'])): ?>
                        <tr>
                            <td colspan="10" class="bg-light">
                                <strong>Observații:</strong>
                                <?php echo nl2br(htmlspecialchars($booking['client_notes'])); ?>
                            </td>
                        </tr>
                    <?php endif; ?>

                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            Nu ai încă rezervări.
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
