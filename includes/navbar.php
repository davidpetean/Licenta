<?php
$unread_notifications = 0;
$unread_messages = 0;

if (isset($_SESSION['user_id']) && isset($conn)) {
    $notif_sql = "SELECT COUNT(*) AS total FROM notifications WHERE user_id = ? AND is_read = 0";
    $notif_stmt = $conn->prepare($notif_sql);
    $notif_stmt->bind_param("i", $_SESSION['user_id']);
    $notif_stmt->execute();
    $notif_result = $notif_stmt->get_result();
    $notif_data = $notif_result->fetch_assoc();
    $unread_notifications = (int)$notif_data['total'];

    $msg_sql = "SELECT COUNT(*) AS total
                FROM messages
                JOIN conversations ON messages.conversation_id = conversations.id
                WHERE messages.sender_id != ?
                AND messages.is_read = 0
                AND (conversations.owner_id = ? OR conversations.renter_id = ?)";

    $msg_stmt = $conn->prepare($msg_sql);
    $msg_stmt->bind_param("iii", $_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_id']);
    $msg_stmt->execute();
    $msg_result = $msg_stmt->get_result();
    $msg_data = $msg_result->fetch_assoc();
    $unread_messages = (int)$msg_data['total'];
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/car-rental-platform/index.php">
            CarRental
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/car-rental-platform/index.php">Acasă</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/car-rental-platform/cars/list.php">Mașini</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/car-rental-platform/about.php">Cum funcționează</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/car-rental-platform/contact.php">Contact</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/car-rental-platform/faq.php">FAQ</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/car-rental-platform/terms.php">Termeni</a>
                </li>
            </ul>

            <ul class="navbar-nav">
                <?php if (isset($_SESSION['user_id'])): ?>

                    <li class="nav-item">
                        <a class="nav-link position-relative" href="/car-rental-platform/chat/inbox.php">
                            Mesaje
                            <?php if ($unread_messages > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?php echo $unread_messages; ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link position-relative" href="/car-rental-platform/notifications/index.php">
                            Notificări
                            <?php if ($unread_notifications > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?php echo $unread_notifications; ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown">
                            <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li>
                                <a class="dropdown-item" href="/car-rental-platform/dashboard.php">
                                    Dashboard
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="/car-rental-platform/user/profile.php">
                                    Profilul meu
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item" href="/car-rental-platform/cars/add.php">
                                    Adaugă mașină
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="/car-rental-platform/cars/my_cars.php">
                                    Mașinile mele
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item" href="/car-rental-platform/bookings/my_bookings.php">
                                    Rezervările mele
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="/car-rental-platform/bookings/received_bookings.php">
                                    Cereri primite
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="/car-rental-platform/favorites/index.php">
                                    Favorite
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="/car-rental-platform/chat/inbox.php">
                                    Mesaje
                                    <?php if ($unread_messages > 0): ?>
                                        <span class="badge bg-danger ms-1">
                                            <?php echo $unread_messages; ?>
                                        </span>
                                    <?php endif; ?>
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="/car-rental-platform/notifications/index.php">
                                    Notificări
                                    <?php if ($unread_notifications > 0): ?>
                                        <span class="badge bg-danger ms-1">
                                            <?php echo $unread_notifications; ?>
                                        </span>
                                    <?php endif; ?>
                                </a>
                            </li>

                            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="/car-rental-platform/admin/index.php">
                                        Admin Panel
                                    </a>
                                </li>
                            <?php endif; ?>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item text-danger" href="/car-rental-platform/logout.php">
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link" href="/car-rental-platform/login.php">Login</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light ms-2 px-3" href="/car-rental-platform/register.php">
                            Register
                        </a>
                    </li>

                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
