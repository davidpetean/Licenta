<?php
require_once 'config/db.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="hero-section">
    <div class="container">
        <h1 class="display-4 fw-bold">Închiriază mașini direct de la persoane fizice</h1>
        <p class="lead mt-3">
            Publică mașina ta sau găsește rapid vehiculul potrivit pentru următoarea ta călătorie.
        </p>
        <a href="/car-rental-platform/cars/list.php" class="btn btn-warning btn-lg mt-3">
            Vezi mașinile disponibile
        </a>
    </div>
</section>

<div class="container my-5">
    <h2 class="section-title text-center">Cum funcționează platforma</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">1. Creezi cont</h5>
                    <p class="card-text">
                        Te înregistrezi rapid și ai acces la toate funcționalitățile platformei.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">2. Publici sau alegi o mașină</h5>
                    <p class="card-text">
                        Poți adăuga propria mașină pentru închiriere sau poți căuta una disponibilă.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">3. Rezervi simplu și rapid</h5>
                    <p class="card-text">
                        Selectezi perioada dorită și trimiți o cerere de rezervare direct din platformă.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
