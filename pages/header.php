
<?php

// démarrer la session si elle n'est pas déjà démarre
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CovoitGo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm">

    <div class="container">

        <a class="navbar-brand fw-bold text-success" href="accueil.php">
            CovoitGo
        </a>

        <div class="ms-auto">

            <a href="accueil.php" class="nav-link d-inline-block me-3">
                Accueil
            </a>

            <?php if (isset($_SESSION['user_id'])): ?>

                <!-- user connecte -->
                   <a href="conducteur.php" class="btn btn-success">
                    Ajouter trajet
                </a>


                <span class="navbar-text me-2">
                    Bonjour <?= htmlspecialchars($_SESSION['user_nom']) ?>
                </span>

                <a href="deconnection.php" class="btn btn-danger">
                    Déconnexion
                </a>
               
            <?php else: ?>

                <!-- user non connecte -->

                <a href="connection.php" class="btn btn-success">
                    Connexion
                </a>

                <a href="inscription.php" class="btn btn-primary">
                    Inscription
                </a>

            <?php endif; ?>

        </div>

    </div>

</nav>

<main class="container py-5">
