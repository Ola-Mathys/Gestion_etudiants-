<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mot de passe oublié</title>
</head>
<body>

<h2>Réinitialisation du mot de passe</h2>

<!-- 🔥 BOUTON ANNULER BIEN VISIBLE -->


<!-- FORMULAIRE -->
<form method="POST">
    <input type="email" name="email" placeholder="Votre email">
    <button type="submit">Envoyer le code</button>
</form>
   <!-- 🔥 BOUTON ANNULER BIEN VISIBLE -->
<div style="margin-bottom:15px;">
    <a href="login.php" style="color:red; font-weight:bold;">
        ❌ Annuler et retourner au login
    </a>
</div>
<hr>

<?php
if ($_POST) {

    $email = trim(strtolower($_POST['email']));

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE LOWER(email) = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {

        $code = rand(100000, 999999);

        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_code'] = $code;

        echo "<p style='color:green;'>Code généré ✔</p>";
        echo "<p><b>CODE TEST : $code</b></p>";

        echo "<a href='verify.php'>Continuer</a>";

    } else {
        echo "<p style='color:red;'>Courriel introuvable ❌</p>";
    }
}
?>

</body>
</html>