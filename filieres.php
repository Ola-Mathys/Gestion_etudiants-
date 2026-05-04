<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// 🔴 SUPPRIMER
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM filieres WHERE id=?")->execute([$id]);
    header("Location: filieres.php");
    exit();
}

// 🟢 AJOUTER
if ($_POST) {
    $nom = $_POST['nom'];
    $pdo->prepare("INSERT INTO filieres (nom) VALUES (?)")->execute([$nom]);
}

// 📋 LISTE
$filieres = $pdo->query("SELECT * FROM filieres");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Filières</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="app">

<div class="sidebar">
    <h2>Admin</h2>
    <a href="index.php">🏠 Dashboard</a>
    <a href="etudiants.php">🎓 Étudiants</a>
    <a href="filieres.php">🏫 Filières</a>
    <a href="logout.php">🚪 Déconnexion</a>
</div>

<div class="main">

<h1>Gestion des filières</h1>

<!-- AJOUT -->
<form method="POST">
    <input type="text" name="nom" placeholder="Nom filière" required>
    <button type="submit">Ajouter</button>
</form>

<hr>

<!-- TABLEAU -->
<table>
<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Actions</th>
</tr>

<?php while($f = $filieres->fetch()) { ?>
<tr>
    <td><?= $f['id'] ?></td>
    <td><?= $f['nom'] ?></td>
    <td>
        <a href="filieres.php?delete=<?= $f['id'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
    </td>
</tr>
<?php } ?>

</table>

</div>
</div>

</body