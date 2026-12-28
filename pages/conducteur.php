<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

session_start();

// user est connect?
if (!isset($_SESSION['user_id'])) {
    header('Location: connection.php');
    exit();
}
require_once __DIR__ . '/../config/database.php';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // recup data form
    $ville_depart = trim($_POST['ville_depart'] ?? '');
    $ville_arrive = trim($_POST['ville_arrive'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $heure = trim($_POST['heure'] ?? '');
    $prix = $_POST['prix'] ?? '';
    $places_disponibles = $_POST['places_disponibles'] ?? '';
    if (
        empty($ville_depart) ||
        empty($ville_arrive) ||
        empty($date) ||
        empty($heure) ||
        $prix === '' ||
        $places_disponibles === ''
    ) {
        $erreur = "Veuillez remplir tous les champs";
    }

    // Vérifier le prix et les places
    elseif (!is_numeric($prix) || $prix < 0) {
        $erreur = "Le prix doit etre un nombre positif";
    }

    elseif (!filter_var($places_disponibles, FILTER_VALIDATE_INT)
            || $places_disponibles < 1) {
        $erreur = "Le nombre de places doit etre un entier superieur a 0";
    }

    else {

        // recup l'identifiant du conducteur connect
        $driver_id = $_SESSION['user_id'];

        // convertir les valeurs num
        $prix = (float) $prix;
        $places_disponibles = (int) $places_disponibles;


        $sql = "INSERT INTO trips
                (driver_id, ville_depart, ville_arrive, heure, `date`, prix, places_disponibles)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

try {

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "issssdi",
        $driver_id,
        $ville_depart,
        $ville_arrive,
        $heure,
        $date,
        $prix,
        $places_disponibles
    );

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    // Redirection seulement si l'insertion réussit
    header('Location: conducteur.php?success=1');
    exit();

} catch (mysqli_sql_exception $e) {

    // Afficher l'erreur MySQL
    $erreur = "Erreur MySQL : " . $e->getMessage();

}

require_once __DIR__ . '/header.php';

?>

<div class="container my-5">

    <h2 class="mb-4">Espace conducteur</h2>

    <?php if (isset($_GET['success'])): ?>

        <div class="alert alert-success">
            Votre trajet a été publié avec succes 
        </div>

    <?php endif; ?>

    <?php if (!empty($erreur)): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($erreur) ?>
        </div>

    <?php endif; ?>

    <div class="card shadow-sm p-4">

        <h4 class="mb-4">Publier un trajet</h4>

        <form method="POST" action="">

            <div class="mb-3">
                <label for="depart" class="form-label">
                    Ville de départ
                </label>

                <input type="text"
                       name="ville_depart"
                       id="depart"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label for="arrivee" class="form-label">
                    Ville d'arrivée
                </label>

                <input type="text"
                       name="ville_arrive"
                       id="arrivee"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label for="date" class="form-label">Date</label>

                <input type="date"
                       name="date"
                       id="date"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label for="heure" class="form-label">Heure</label>

                <input type="time"
                       name="heure"
                       id="heure"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label for="prix" class="form-label">Prix (DH)</label>

                <input type="number"
                       name="prix"
                       id="prix"
                       class="form-control"
                       min="0"
                       step="0.01"
                       required>
            </div>

            <div class="mb-3">
                <label for="places" class="form-label">
                    Places disponibles
                </label>

                <input type="number"
                       name="places_disponibles"
                       id="places"
                       class="form-control"
                       min="1"
                       required>
            </div>

            <button type="submit" class="btn btn-success">
                Publier mon trajet
            </button>

        </form>

    </div>

</div>

<?php
require_once __DIR__ . '/footer.php';
?>
