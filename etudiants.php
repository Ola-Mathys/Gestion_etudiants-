<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
// 🔍 RECHERCHE (ICI 👇)
$search = $_GET['search'] ?? '';

// 🔴 SUPPRESSION
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM etudiants WHERE id=?");
    $stmt->execute([$id]);
    header("Location: etudiants.php");
    exit();
}

// 🟢 AJOUT
if ($_POST) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $filiere_id = $_POST['filiere_id'];

    $stmt = $pdo->prepare("INSERT INTO etudiants (nom, prenom, filiere_id) VALUES (?, ?, ?)");
    $stmt->execute([$nom, $prenom, $filiere_id]);
}

// 📋 LISTE
$sql = "SELECT etudiants.*, filieres.nom AS filiere_nom 
        FROM etudiants 
        JOIN filieres ON etudiants.filiere_id = filieres.id";

$req = $pdo->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Étudiants</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="app">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Admin</h2>
        <a href="index.php">🏠 Dashboard</a>
        <a href="etudiants.php">🎓 Étudiants</a>
        <a href="filieres.php">🏫 Filières</a>
        <a href="logout.php">🚪 Déconnexion</a>
    </div>

    <!-- MAIN -->
    <div class="main">

        <h1>Gestion des étudiants</h1>

        <!-- 🟢 FORMULAIRE AJOUT -->
        <h2>Ajouter un étudiant</h2>

        <form method="POST">
            <input type="text" name="nom" placeholder="Nom" required>
            <input type="text" name="prenom" placeholder="Prénom" required>

            <select name="filiere_id">
                <?php
                $f = $pdo->query("SELECT * FROM filieres");
                while($row = $f->fetch()) {
                    echo "<option value='".$row['id']."'>".$row['nom']."</option>";
                }
                ?>
            </select>

            <button type="submit">Ajouter</button>
        </form>

        <hr>

        <!-- 📋 TABLEAU -->
        <h2>Liste des étudiants</h2>

        <table border="1">
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Filière</th>
                <th>Actions</th>
            </tr>

            <?php while($row = $req->fetch()) { ?>
            <tr>
                <td><?= $row['nom'] ?></td>
                <td><?= $row['prenom'] ?></td>
                <td><?= $row['filiere_nom'] ?></td>
                <td>
                    <a href="update.php?id=<?= $row['id'] ?>">Modifier</a> |
                    <a href="etudiants.php?delete=<?= $row['id'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
                </td>
            </tr>
            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>