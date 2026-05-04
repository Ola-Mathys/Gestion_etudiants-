<?php
include 'db.php';

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$filiere_id = $_POST['filiere_id'];

$sql = "INSERT INTO etudiants (nom, prenom, filiere_id) VALUES (?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$nom, $prenom, $filiere_id]);

header("Location: index.php?success=1");
exit();
?>