<?php include 'db.php'; ?>

<?php
// DASHBOARD
$totalEtudiants = $pdo->query("SELECT COUNT(*) FROM etudiants")->fetchColumn();
$totalFilieres = $pdo->query("SELECT COUNT(*) FROM filieres")->fetchColumn();

$dernier = $pdo->query("SELECT nom, prenom FROM etudiants ORDER BY id DESC LIMIT 1")->fetch();

// RECHERCHE
$search = $_GET['search'] ?? '';

if ($search != "") {
    $sql = "SELECT etudiants.*, filieres.nom AS filiere_nom 
            FROM etudiants 
            JOIN filieres ON etudiants.filiere_id = filieres.id
            WHERE etudiants.nom LIKE :search 
            OR etudiants.prenom LIKE :search";

    $req = $pdo->prepare($sql);
    $req->execute(['search' => "%$search%"]);
} else {
    $sql = "SELECT etudiants.*, filieres.nom AS filiere_nom 
            FROM etudiants 
            JOIN filieres ON etudiants.filiere_id = filieres.id";

    $req = $pdo->query($sql);
}
?>
<?php
    session_start();

    if (!isset($_SESSION['admin'])) {
        header("Location: login.php");
        exit();
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestion Étudiants</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="script.js"></script>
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

    <!-- CONTENU PRINCIPAL -->
    <div class="main">

        <h1>Dashboard</h1>

        <!-- 🔵 CARTES -->
        <div class="dashboard-app">

            <div class="card blue">
                <h3>👨‍🎓 Étudiants</h3>
                <p><?= $totalEtudiants ?></p>
            </div>

            <div class="card green">
                <h3>🏫 Filières</h3>
                <p><?= $totalFilieres ?></p>
            </div>

        </div>
    </div>

    <!-- 🔽 FORMULAIRE -->
    <h2>Ajouter un étudiant</h2>

    <?php
        if(isset($_GET['success'])) {
            echo "<p style='color:green;text-align:center;'>Étudiant ajouté ✔</p>";
        }
        if(isset($_GET['deleted'])) {
            echo "<p style='color:red;text-align:center;'>Étudiant supprimé ✔</p>";
        }
    ?>


<form action="traitement.php" method="POST" onsubmit="return verifierForm()">

    <input type="text" name="nom" placeholder="Nom"><br><br>

    <input type="text" name="prenom" placeholder="Prénom"><br><br>

    <select name="filiere_id">
        <?php
        $f = $pdo->query("SELECT * FROM filieres");
        while($row = $f->fetch()) {
            echo "<option value='".$row['id']."'>".$row['nom']."</option>";
        }
        ?>
    </select><br><br>

    <button type="submit">Envoyer</button>

</form>

<hr>

<!-- RECHERCHE -->
<form method="GET">
    <input type="text" name="search" placeholder="Rechercher un étudiant..." 
           value="<?= $_GET['search'] ?? '' ?>">
    <button type="submit">Rechercher</button>
</form>

<!-- RESET SIMPLE (à styliser dans CSS) -->
<p>
    <a href="index.php">Réinitialiser la liste</a>
</p>

<hr>

<!-- TABLEAU -->
<h2>Liste des étudiants</h2>

<?php
if ($req->rowCount() == 0) {
    echo "<p style='text-align:center;color:red;'>Aucun étudiant trouvé</p>";
}
?>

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
        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
