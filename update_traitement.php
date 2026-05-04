<?php
include 'db.php';

$id = $_POST['id'];
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$filiere_id = $_POST['filiere_id'];

$sql = "UPDATE etudiants 
        SET nom=?, prenom=?, filiere_id=? 
        WHERE id=?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$nom, $prenom, $filiere_id, $id]);

header("Location: index.php");
?>