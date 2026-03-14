<?php
session_start();
require_once("PDO.php");
$sql = "INSERT INTO pannier(clientId, produitId, quantite) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->execute([$_SESSION["client_id"], $_GET['id'], 1]);
header("location: accueil.php");
?>