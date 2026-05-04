<?php
session_start();
include 'db.php';

if ($_POST) {

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE nom=? AND prenom=? AND password=?");
    $stmt->execute([$nom, $prenom, $password]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['admin'] = $user['nom'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Identifiants incorrects ❌";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Connexion Admin</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="login-container">

    <div class="login-box">

        <h2>Connexion Admin</h2>

        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="POST">

            <input type="text" name="nom" placeholder="Nom" required>

            <input type="text" name="prenom" placeholder="Prénom" required>

            <input type="password" name="password" placeholder="Mot de passe" required>

            <button type="submit">Se connecter</button>

        </form>

        <a href="forgot.php" class="forgot">
            Mot de passe oublié ?
        </a>

    </div>

</div>

</body>
</html>