
<?php
session_start();
require_once __DIR__ . '/../config/database.php';
$erreur = "";
$email = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
      if (empty($email) || empty($password)) {

        $erreur = "veuillez remplir tous les champs";

    } else {

        $sql = "SELECT id, nom, email, password
                FROM users
                WHERE email = ?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) === 1) {

            $user = mysqli_fetch_assoc($result);
           if (password_verify($password, $user['password'])) {

                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nom'] = $user['nom'];
                header('Location: accueil.php');
                exit();

            } else {

                $erreur = "Email ou mot de passe incorrect";
            }

        } else {

            $erreur = "Email ou mot de passe incorrect";
        }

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
                    Connexion
                </h2>

                <?php if (!empty($erreur)): ?>

                    <div class="alert alert-danger">
                        <?= htmlspecialchars($erreur) ?>
                    </div>

                <?php endif; ?>

                <form method="POST" action="">

                    <div class="mb-3">

                        <label for="email" class="form-label">
                            Email
                        </label>

                        <input
                            type="email"name="email"id="email"class="form-control"value="<?= htmlspecialchars($email) ?>"required>

                    </div>

                    <div class="mb-3">

                        <label for="password" class="form-label">
                            Mot de passe
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            required
                        >

                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Se connecter
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php
require_once __DIR__ . '/footer.php';
?>
