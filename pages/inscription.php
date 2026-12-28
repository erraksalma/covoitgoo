<?php 
require_once __DIR__. '/../config/database.php';

$erreur="";
$message="";
if($_SERVER['REQUEST_METHOD']==='POST'){
    $nom= trim($_POST['nom']?? '');
    $email=trim($_POST['email']??'');
    $phone= trim($_POST['phone']?? '');
    $password= trim($_POST['password']?? '');
    if( empty($nom)|| empty($email)|| empty($phone)|| empty($password)){
        $erreur="tous les chapms obligatoires";
    }
elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $erreur="l'adresse email n'est pas valide";

} else {
    //requette sql
    $sql = "SELECT id FROM users WHERE email = ?";
//requete mysqli
    $stmt = mysqli_prepare($con, $sql);
//assosier parametre
    mysqli_stmt_bind_param($stmt, "s", $email);
//execute requete
    mysqli_stmt_execute($stmt);
//recuperer result
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $erreur = "cette adresse email est deja utilise";
    }
    mysqli_stmt_close($stmt);


}if (empty($erreur)) {
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (nom, email, phone, password)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($con, $sql);

    mysqli_stmt_bind_param(
        $stmt,"ssss",$nom, $email,$phone,$password_hash
    );

    mysqli_stmt_execute($stmt);

    $message = "Votre compte a ete cree avec succss";

    mysqli_stmt_close($stmt);
}

}
require_once __DIR__ . '/header.php';
?>

<div class="container my-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow-sm border-0 p-4">

                <h2 class="text-center mb-4">
                    Créer un compte
                </h2>

                <!-- message erreur -->
                <?php if (!empty($erreur)): ?>

                    <div class="alert alert-danger">
                        <?= htmlspecialchars($erreur) ?>
                    </div>

                <?php endif; ?>

                <!--message  reussite -->
                <?php if (!empty($message)): ?>

                    <div class="alert alert-success">
                        <?= htmlspecialchars($message) ?>
                    </div>

                <?php endif; ?>

<form method="POST" action="">
     <div class="mb-3">
        <label for="nom" class="form-label">Nom complet</label>
        <input
            type="text"name="nom"id="nom"class="form-control"required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email"name="email"id="email"class="form-control"required>
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Téléphone</label>
        <input type="text" name="phone"  id="phone"class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" name="password"  id="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">
        Créer mon compte
    </button>

</form>

<?php

require_once __DIR__ . '/footer.php';

?>