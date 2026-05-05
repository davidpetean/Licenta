<?php
require_once '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

$brand = trim($_GET['brand'] ?? '');
$model = trim($_GET['model'] ?? '');
$city = trim($_GET['city'] ?? '');
$min_price = trim($_GET['min_price'] ?? '');
$max_price = trim($_GET['max_price'] ?? '');
$min_year = trim($_GET['min_year'] ?? '');
$max_year = trim($_GET['max_year'] ?? '');
$fuel_type = trim($_GET['fuel_type'] ?? '');
$transmission = trim($_GET['transmission'] ?? '');
$min_seats = trim($_GET['min_seats'] ?? '');
$available_from = trim($_GET['available_from'] ?? '');
$available_to = trim($_GET['available_to'] ?? '');
$sort = trim($_GET['sort'] ?? '');

$sql = "SELECT cars.*, users.full_name
        FROM cars
        JOIN users ON cars.user_id = users.id
        WHERE 1=1";

$params = [];
$types = '';

if ($brand !== '') {
    $sql .= " AND cars.brand LIKE ?";
    $params[] = "%$brand%";
    $types .= 's';
}

if ($model !== '') {
    $sql .= " AND cars.model LIKE ?";
    $params[] = "%$model%";
    $types .= 's';
}

if ($city !== '') {
    $sql .= " AND cars.city LIKE ?";
    $params[] = "%$city%";
    $types .= 's';
}

if ($min_price !== '' && is_numeric($min_price)) {
    $sql .= " AND cars.price_per_day >= ?";
    $params[] = (float)$min_price;
    $types .= 'd';
}

if ($max_price !== '' && is_numeric($max_price)) {
    $sql .= " AND cars.price_per_day <= ?";
    $params[] = (float)$max_price;
    $types .= 'd';
}

if ($min_year !== '' && is_numeric($min_year)) {
    $sql .= " AND cars.year >= ?";
    $params[] = (int)$min_year;
    $types .= 'i';
}

if ($max_year !== '' && is_numeric($max_year)) {
    $sql .= " AND cars.year <= ?";
    $params[] = (int)$max_year;
    $types .= 'i';
}

if ($fuel_type !== '') {
    $sql .= " AND cars.fuel_type = ?";
    $params[] = $fuel_type;
    $types .= 's';
}

if ($transmission !== '') {
    $sql .= " AND cars.transmission = ?";
    $params[] = $transmission;
    $types .= 's';
}

if ($min_seats !== '' && is_numeric($min_seats)) {
    $sql .= " AND cars.seats >= ?";
    $params[] = (int)$min_seats;
    $types .= 'i';
}

if ($available_from !== '' && $available_to !== '') {
    $sql .= " AND cars.id NOT IN (
                SELECT bookings.car_id
                FROM bookings
                WHERE bookings.status IN ('pending', 'approved')
                AND (
                    (bookings.start_date <= ? AND bookings.end_date >= ?)
                    OR
                    (bookings.start_date <= ? AND bookings.end_date >= ?)
                    OR
                    (bookings.start_date >= ? AND bookings.end_date <= ?)
                )
             )";

    $params[] = $available_from;
    $params[] = $available_from;
    $params[] = $available_to;
    $params[] = $available_to;
    $params[] = $available_from;
    $params[] = $available_to;
    $types .= 'ssssss';
}

switch ($sort) {
    case 'price_asc':
        $sql .= " ORDER BY cars.price_per_day ASC";
        break;
    case 'price_desc':
        $sql .= " ORDER BY cars.price_per_day DESC";
        break;
    case 'year_desc':
        $sql .= " ORDER BY cars.year DESC";
        break;
    case 'year_asc':
        $sql .= " ORDER BY cars.year ASC";
        break;
    case 'brand_asc':
        $sql .= " ORDER BY cars.brand ASC, cars.model ASC";
        break;
    default:
        $sql .= " ORDER BY cars.created_at DESC";
        break;
}

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

    <div class="container my-5">
        <h2 class="mb-4">Mașini disponibile</h2>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Marcă</label>
                        <input type="text" name="brand" class="form-control" value="<?php echo htmlspecialchars($brand); ?>" placeholder="Ex: Audi">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Model</label>
                        <input type="text" name="model" class="form-control" value="<?php echo htmlspecialchars($model); ?>" placeholder="Ex: A4">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Oraș</label>
                        <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($city); ?>" placeholder="Ex: Cluj-Napoca">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Combustibil</label>
                        <select name="fuel_type" class="form-select">
                            <option value="">Toate</option>
                            <option value="Benzină" <?php echo $fuel_type === 'Benzină' ? 'selected' : ''; ?>>Benzină</option>
                            <option value="Motorină" <?php echo $fuel_type === 'Motorină' ? 'selected' : ''; ?>>Motorină</option>
                            <option value="Hibrid" <?php echo $fuel_type === 'Hibrid' ? 'selected' : ''; ?>>Hibrid</option>
                            <option value="Electric" <?php echo $fuel_type === 'Electric' ? 'selected' : ''; ?>>Electric</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Transmisie</label>
                        <select name="transmission" class="form-select">
                            <option value="">Toate</option>
                            <option value="Manuală" <?php echo $transmission === 'Manuală' ? 'selected' : ''; ?>>Manuală</option>
                            <option value="Automată" <?php echo $transmission === 'Automată' ? 'selected' : ''; ?>>Automată</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Preț minim / zi</label>
                        <input type="number" step="0.01" name="min_price" class="form-control" value="<?php echo htmlspecialchars($min_price); ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Preț maxim / zi</label>
                        <input type="number" step="0.01" name="max_price" class="form-control" value="<?php echo htmlspecialchars($max_price); ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Locuri minime</label>
                        <input type="number" name="min_seats" class="form-control" value="<?php echo htmlspecialchars($min_seats); ?>" min="1">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">An minim</label>
                        <input type="number" name="min_year" class="form-control" value="<?php echo htmlspecialchars($min_year); ?>" min="1990" max="2035">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">An maxim</label>
                        <input type="number" name="max_year" class="form-control" value="<?php echo htmlspecialchars($max_year); ?>" min="1990" max="2035">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Disponibil de la</label>
                        <input type="date" name="available_from" class="form-control" value="<?php echo htmlspecialchars($available_from); ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Disponibil până la</label>
                        <input type="date" name="available_to" class="form-control" value="<?php echo htmlspecialchars($available_to); ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Sortare</label>
                        <select name="sort" class="form-select">
                            <option value="">Cele mai noi</option>
                            <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Preț crescător</option>
                            <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Preț descrescător</option>
                            <option value="year_desc" <?php echo $sort === 'year_desc' ? 'selected' : ''; ?>>An descrescător</option>
                            <option value="year_asc" <?php echo $sort === 'year_asc' ? 'selected' : ''; ?>>An crescător</option>
                            <option value="brand_asc" <?php echo $sort === 'brand_asc' ? 'selected' : ''; ?>>Marcă A-Z</option>
                        </select>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-dark">Aplică filtrele</button>
                        <a href="list.php" class="btn btn-outline-secondary">Resetează</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($car = $result->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <?php
                            $img_sql = "SELECT image FROM car_images WHERE car_id = ? LIMIT 1";
                            $img_stmt = $conn->prepare($img_sql);
                            $img_stmt->bind_param("i", $car['id']);
                            $img_stmt->execute();
                            $img_result = $img_stmt->get_result();
                            $img = $img_result->fetch_assoc();
                            ?>

                            <?php if ($img): ?>
                                <img src="/car-rental-platform/uploads/<?php echo htmlspecialchars($img['image']); ?>" class="card-img-top">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/400x250" class="card-img-top">
                            <?php endif; ?>

                            <div class="card-body">
                                <h5 class="card-title">
                                    <?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?>
                                </h5>

                                <p class="mb-1"><strong>An:</strong> <?php echo $car['year']; ?></p>
                                <p class="mb-1"><strong>Oraș:</strong> <?php echo htmlspecialchars($car['city']); ?></p>
                                <p class="mb-1"><strong>Combustibil:</strong> <?php echo htmlspecialchars($car['fuel_type']); ?></p>
                                <p class="mb-1"><strong>Transmisie:</strong> <?php echo htmlspecialchars($car['transmission']); ?></p>
                                <p class="mb-1"><strong>Locuri:</strong> <?php echo htmlspecialchars((string)$car['seats']); ?></p>
                                <p class="mb-2"><strong>Proprietar:</strong> <?php echo htmlspecialchars($car['full_name']); ?></p>

                                <h6 class="text-primary">
                                    <?php echo number_format($car['price_per_day'], 2); ?> RON / zi
                                </h6>

                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    <a href="details.php?id=<?php echo $car['id']; ?>" class="btn btn-dark btn-sm">
                                        Vezi detalii
                                    </a>

                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <?php
                                        $fav_sql = "SELECT id FROM favorites WHERE user_id = ? AND car_id = ?";
                                        $fav_stmt = $conn->prepare($fav_sql);
                                        $fav_stmt->bind_param("ii", $_SESSION['user_id'], $car['id']);
                                        $fav_stmt->execute();
                                        $fav_result = $fav_stmt->get_result();
                                        $is_favorite = $fav_result->num_rows > 0;
                                        ?>

                                        <a href="../favorites/toggle.php?car_id=<?php echo $car['id']; ?>" class="btn btn-outline-danger btn-sm">
                                            <?php echo $is_favorite ? 'Elimină favorit' : 'Adaugă la favorite'; ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        Nu există mașini care să corespundă filtrelor selectate.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

<?php include '../includes/footer.php'; ?>