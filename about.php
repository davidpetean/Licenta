<?php
include 'includes/header.php';
include 'includes/navbar.php';
?>

    <div class="container my-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold">Cum funcționează platforma</h1>
            <p class="text-muted">
                CarRental este o platformă prin care persoanele fizice pot publica mașini pentru închiriere,
                iar alți utilizatori le pot rezerva rapid și sigur.
            </p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <h4>1. Creezi un cont</h4>
                        <p class="text-muted">
                            Utilizatorii își creează un cont pentru a putea adăuga mașini, face rezervări,
                            salva favorite și lăsa review-uri.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <h4>2. Alegi sau publici o mașină</h4>
                        <p class="text-muted">
                            Proprietarii pot publica mașini cu imagini, preț, detalii tehnice și disponibilitate.
                            Clienții pot căuta mașini folosind filtre avansate.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <h4>3. Trimiți cererea de rezervare</h4>
                        <p class="text-muted">
                            Clientul selectează perioada, opționalele dorite și trimite cererea.
                            Proprietarul poate aproba sau respinge rezervarea.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h3 class="mb-3">Funcționalități principale</h3>

                <div class="row">
                    <div class="col-md-6">
                        <ul class="mb-0">
                            <li>Autentificare și cont utilizator</li>
                            <li>Adăugare mașini cu mai multe imagini</li>
                            <li>Listare și filtrare avansată</li>
                            <li>Rezervare în mai mulți pași</li>
                        </ul>
                    </div>

                    <div class="col-md-6">
                        <ul class="mb-0">
                            <li>Servicii opționale la rezervare</li>
                            <li>Favorite / wishlist</li>
                            <li>Review-uri și rating-uri</li>
                            <li>Panou de administrare</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>