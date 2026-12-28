
<?php

// demarrer la session
session_start();

// vider les donnes de la session
$_SESSION = [];

// detruire la session
session_destroy();

// rediriger vers accueil
header('Location: accueil.php');
exit();

?>
