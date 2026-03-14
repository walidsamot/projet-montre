<?php
session_start();
require_once("PDO.php");


if (!isset($_SESSION["client_id"]) || !isset($_GET['id'])) {
    header("Location: pannier.php");
    exit;
}

$client_id = $_SESSION["client_id"];
$produit_id = $_GET['id'];

$sql = "DELETE FROM pannier WHERE clientId = ? AND produitId = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$client_id, $produit_id]);

header("Location: pannier.php");
exit;
