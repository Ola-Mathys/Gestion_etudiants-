<?php
session_start();
?>

<h2>Code de vérification</h2>

<form method="POST">

    <input type="text" name="code" placeholder="Entrer le code"><br><br>

    <button type="submit">Vérifier</button>

</form>

<?php
if ($_POST) {

    if ($_POST['code'] == $_SESSION['reset_code']) {

        header("Location: new_password.php");
        exit();

    } else {
        echo "<p style='color:red;'>Code incorrect</p>";
    }
}
?>