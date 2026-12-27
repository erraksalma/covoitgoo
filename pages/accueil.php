```php
<?php require_once 'header.php'; ?>

<section class="text-center mb-5">
    <h1 class="fw-bold">Voyagez ensemble avec CovoitGo</h1>
    <p class="text-muted">Trouvez facilement votre prochain trajet.</p>
</section>

<!-- Formulaire de recherche -->
<section class="card shadow-sm border-0 p-4 mb-5">
    <h4 class="mb-3">Rechercher un trajet</h4>

    <form>
        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label">Ville de départ</label>
                <input type="text" class="form-control" placeholder="Ex : Safi">
            </div>

            <div class="col-md-5">
                <label class="form-label">Ville d'arrivée</label>
                <input type="text" class="form-control" placeholder="Ex : Marrakech">
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-success w-100">Rechercher</button>
            </div>
        </div>
    </form>
</section>

<!-- Cartes des trajets -->
<h3 class="mb-4">Trajets disponibles</h3>

<div class="row g-4">

    <div class="col-md-6">
        <div class="card p-3 shadow-sm border-0">
            <h5>Safi → Marrakech</h5>
            <p class="text-muted mb-2">Date : 28/12/2026</p>
            <p class="mb-2">Heure : 09:00</p>
            <div class="d-flex justify-content-between">
                <strong class="text-success">80 DH</strong>
                <span>3 places disponibles</span>
            </div>
            <button class="btn btn-outline-success mt-3">Voir le trajet</button>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3 shadow-sm border-0">
            <h5>Casablanca → Rabat</h5>
            <p class="text-muted mb-2">Date : 29/12/2026</p>
            <p class="mb-2">Heure : 10:30</p>
            <div class="d-flex justify-content-between">
                <strong class="text-success">50 DH</strong>
                <span>2 places disponibles</span>
            </div>
            <button class="btn btn-outline-success mt-3">Voir le trajet</button>
        </div>
    </div>

</div>

<?php require_once 'footer.php'; ?>
```