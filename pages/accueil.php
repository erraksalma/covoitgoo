
<?php
require_once __DIR__ . '/../config/database.php';
$depart = trim($_GET['depart'] ?? '');
$arrivee = trim($_GET['arrivee'] ?? '');
//preparation de la requête SQL

$sql = "SELECT * FROM trips
        WHERE ville_depart LIKE CONCAT('%', ?, '%')
        AND ville_arrive LIKE CONCAT('%', ?, '%')
        ORDER BY date ASC, heure ASC";

//preparation de requete avc mysqli
$stmt = mysqli_prepare($con, $sql);
//associer les valeurs aux paramatres
mysqli_stmt_bind_param($stmt, "ss", $depart, $arrivee);
//execute requete
mysqli_stmt_execute($stmt);

//recupere result
$result = mysqli_stmt_get_result($stmt);
require_once __DIR__ . '/header.php';?>
<section class="text-center mb-5">
    <h1 class="fw-bold">Voyagez ensemble avec CovoitGo</h1>
    <p class="text-muted">
        Trouvez facilement votre prochain trajet.
    </p>
</section>
<section class="card shadow-sm border-0 p-4 mb-5">

    <h4 class="mb-3">Rechercher un trajet</h4>

    <form method="GET" action="accueil.php">

        <div class="row g-3">

            <div class="col-md-5">
                <label for="depart" class="form-label">
                    Ville de départ
                </label>

                <input
                    type="text"
                    id="depart"
                    name="depart" 
                    class="form-control"
                    placeholder="Ex : Safi"
                    value="<?= htmlspecialchars($depart) ?>"
                >
            </div>

            <div class="col-md-5">
                <label for="arrivee" class="form-label">
                    Ville d'arrivée
                </label>

                <input
                    type="text"
                    id="arrivee"
                    name="arrivee"
                    class="form-control"
                    placeholder="Ex : Marrakech"
                    value="<?= htmlspecialchars($arrivee) ?>"
                >
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    Rechercher
                </button>
            </div>

        </div>

    </form>

</section>
<h3 class="mb-4">Trajets disponibles</h3>

<div class="row g-4">

    <?php if (mysqli_num_rows($result) > 0): ?>

        <?php while ($trajet = mysqli_fetch_assoc($result)): ?> 

            <div class="col-md-6 col-lg-4">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-body">

                        <h5 class="card-title">
                            <?= htmlspecialchars($trajet['ville_depart']) ?>
                            →
                            <?= htmlspecialchars($trajet['ville_arrive']) ?>
                        </h5>

                        <p class="card-text">
                            <strong>Date :</strong>
                            <?= htmlspecialchars($trajet['date']) ?>
                        </p>

                        <p class="card-text">
                            <strong>Heure :</strong>
                            <?= htmlspecialchars($trajet['heure']) ?>
                        </p>

                        <p class="card-text">
                            <strong>Prix :</strong>
                            <?= htmlspecialchars($trajet['prix']) ?> DH
                        </p>

                        <p class="card-text">
                            <strong>Places disponibles :</strong>
                            <?= htmlspecialchars($trajet['places_disponibles']) ?>
                        </p>

                    </div>

                </div>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="col-12">
            <p class="alert alert-info">
                Aucun trajet trouvé.
            </p>
        </div>

    <?php endif; ?>

</div>

<?php

mysqli_stmt_close($stmt);
require_once __DIR__ . '/footer.php';

?>
