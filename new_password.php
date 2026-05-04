<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nouveau mot de passe</title>
</head>
<body>

<h2>Nouveau mot de passe</h2>

<form method="POST">

    <input type="password" name="password" placeholder="Nouveau mot de passe" required>

    <button type="submit">Changer</button>

    <!-- 🔥 BOUTON ANNULER À CÔTÉ -->
    <a href="index.php" 
       style="margin-left:10px; color:red; font-weight:bold;">
       ❌ Annuler
    </a>

</form>

<?php
if ($_POST) {

    $email = $_SESSION['reset_email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("UPDATE admin SET password = ? WHERE email = ?");
    $stmt->execute([$password, $email]);

    // vider session reset
    unset($_SESSION['reset_email']);
    unset($_SESSION['reset_code']);

    echo "<p style='color:green;'>Mot de passe modifié ✔</p>";

    echo "<a href='index.php'>Retour à l'interface</a>";
}
?>

</body>
</html>