<?php
include 'db.php';

// récupérer l'id de l'étudiant
$id = $_GET['id'];

// récupérer les infos de l'étudiant
$sql = "SELECT * FROM etudiants WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$etudiant = $stmt->fetch();

// récupérer les filières
$filieres = $pdo->query("SELECT * FROM filieres");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modifier étudiant</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="edit-container">

    <h2>✏️ Modifier l'étudiant</h2>

    <form class="form-edit" action="update_traitement.php" method="POST">

        <!-- ID caché -->
        <input type="hidden" name="id" value="<?= $etudiant['id'] ?>">

        <!-- Nom -->
        <input type="text" name="nom" value="<?= $etudiant['nom'] ?>" placeholder="Nom"><br><br>

        <!-- Prénom -->
        <input type="text" name="prenom" value="<?= $etudiant['prenom'] ?>" placeholder="Prénom"><br><br>

        <!-- Filière -->
        <select name="filiere_id">
            <?php while($f = $filieres->fetch()) { ?>
                <option value="<?= $f['id'] ?>"
                    <?= ($f['id'] == $etudiant['filiere_id']) ? 'selected' : '' ?>>
                    <?= $f['nom'] ?>
                </option>
            <?php } ?>
        </select><br><br>

        <button type="submit">Modifier</button>

    </form>

</div>

</body>
</html>