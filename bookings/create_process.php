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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../cars/list.php");
    exit;
}

$renter_id = $_SESSION['user_id'];

$car_id = (int) ($_POST['car_id'] ?? 0);
$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$client_phone = trim($_POST['client_phone'] ?? '');
$client_notes = trim($_POST['client_notes'] ?? '');
$selected_options = $_POST['options'] ?? [];
$payment_method = trim($_POST['payment_method'] ?? '');

$allowed_payment_methods = [
    'cash',
    'card',
    'bank_transfer',
    'crypto',
    'digital_wallet'
];

if (
    empty($car_id) ||
    empty($start_date) ||
    empty($end_date) ||
    empty($client_phone) ||
    empty($payment_method)
) {
    header("Location: create.php?car_id=$car_id&error=empty_fields");
    exit;
}

if (!in_array($payment_method, $allowed_payment_methods)) {
    header("Location: create.php?car_id=$car_id&error=invalid_payment_method");
    exit;
}

if ($start_date > $end_date || $start_date < date('Y-m-d')) {
    header("Location: create.php?car_id=$car_id&error=invalid_dates");
    exit;
}

$car_sql = "SELECT * FROM cars WHERE id = ?";
$car_stmt = $conn->prepare($car_sql);
$car_stmt->bind_param("i", $car_id);
$car_stmt->execute();
$car_result = $car_stmt->get_result();

if ($car_result->num_rows === 0) {
    header("Location: ../cars/list.php");
    exit;
}

$car = $car_result->fetch_assoc();

if ($car['user_id'] == $renter_id) {
    header("Location: ../cars/details.php?id=$car_id&error=own_car");
    exit;
}

$check_sql = "SELECT id FROM bookings
              WHERE car_id = ?
              AND status IN ('pending', 'approved')
              AND (
                    (start_date <= ? AND end_date >= ?)
                    OR
                    (start_date <= ? AND end_date >= ?)
                    OR
                    (start_date >= ? AND end_date <= ?)
              )";

$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param(
    "issssss",
    $car_id,
    $start_date,
    $start_date,
    $end_date,
    $end_date,
    $start_date,
    $end_date
);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    header("Location: create.php?car_id=$car_id&error=car_unavailable");
    exit;
}

$days = (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24) + 1;
$car_price = $days * $car['price_per_day'];

$options_price = 0;
$valid_options = [];

if (!empty($selected_options) && is_array($selected_options)) {
    foreach ($selected_options as $option_id) {
        $option_id = (int) $option_id;

        $option_sql = "SELECT id, price FROM booking_options WHERE id = ?";
        $option_stmt = $conn->prepare($option_sql);
        $option_stmt->bind_param("i", $option_id);
        $option_stmt->execute();
        $option_result = $option_stmt->get_result();

        if ($option_result->num_rows > 0) {
            $option = $option_result->fetch_assoc();

            $options_price += (float) $option['price'];

            $valid_options[] = [
                'id' => (int) $option['id'],
                'price' => (float) $option['price']
            ];
        }
    }
}

$final_price = $car_price + $options_price;

$insert_sql = "INSERT INTO bookings (
                    car_id,
                    renter_id,
                    start_date,
                    end_date,
                    total_price,
                    status,
                    client_phone,
                    client_notes,
                    options_price,
                    final_price,
                    payment_method,
                    payment_status
                ) VALUES (?, ?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?, 'pending')";

$insert_stmt = $conn->prepare($insert_sql);

$insert_stmt->bind_param(
    "iissdssdds",
    $car_id,
    $renter_id,
    $start_date,
    $end_date,
    $car_price,
    $client_phone,
    $client_notes,
    $options_price,
    $final_price,
    $payment_method
);

if (!$insert_stmt->execute()) {
    header("Location: create.php?car_id=$car_id&error=unknown");
    exit;
}

$booking_id = $insert_stmt->insert_id;

if (!empty($valid_options)) {
    foreach ($valid_options as $option) {
        $selected_sql = "INSERT INTO booking_selected_options (booking_id, option_id, price)
                         VALUES (?, ?, ?)";
        $selected_stmt = $conn->prepare($selected_sql);
        $selected_stmt->bind_param("iid", $booking_id, $option['id'], $option['price']);
        $selected_stmt->execute();
    }
}

$notification_title = "Cerere nouă de rezervare";
$notification_message = "Ai primit o cerere nouă de rezervare pentru mașina " . $car['brand'] . " " . $car['model'] . ".";
$notification_link = "/car-rental-platform/bookings/received_bookings.php";

$notification_sql = "INSERT INTO notifications (user_id, title, message, link)
                     VALUES (?, ?, ?, ?)";
$notification_stmt = $conn->prepare($notification_sql);
$notification_stmt->bind_param(
    "isss",
    $car['user_id'],
    $notification_title,
    $notification_message,
    $notification_link
);
$notification_stmt->execute();

header("Location: create.php?car_id=$car_id&success=1");
exit;