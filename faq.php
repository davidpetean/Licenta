<?php
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container my-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Întrebări frecvente</h1>
        <p class="text-muted">
            Răspunsuri la cele mai comune întrebări despre utilizarea platformei.
        </p>
    </div>

    <div class="accordion shadow-sm" id="faqAccordion">
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                    Cum pot rezerva o mașină?
                </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Alegi o mașină din listă, intri pe pagina de detalii, apeși pe butonul de rezervare,
                    completezi perioada, datele de contact și serviciile opționale, apoi trimiți cererea.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                    Pot adăuga propria mașină?
                </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Da. După autentificare, poți accesa secțiunea „Adaugă o mașină” și poți introduce
                    detaliile mașinii, prețul pe zi și imaginile.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                    Cine aprobă rezervarea?
                </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Proprietarul mașinii primește cererea de rezervare și poate să o aprobe sau să o respingă
                    din pagina „Cererile primite”.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                    Pot salva mașini la favorite?
                </button>
            </h2>
            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Da. Utilizatorii autentificați pot adăuga mașini la favorite și le pot vedea ulterior
                    în secțiunea „Favorite”.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                    Când pot lăsa un review?
                </button>
            </h2>
            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Review-ul poate fi adăugat după ce rezervarea este aprobată sau finalizată,
                    pentru a menține relevanța feedback-ului.
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
