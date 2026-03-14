<?php
session_start();
require_once("PDO.php");

if (!isset($_SESSION["client_id"])) {
    header("Location: pannier.php");
    exit;
}

if (!empty($_POST['quantites'])) {
    foreach ($_POST['quantites'] as $produit_id => $quantite) {
        $quantite = max(1, (int)$quantite); 

        $sql = "UPDATE pannier SET quantite = ? WHERE clientId = ? AND produitId = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$quantite, $_SESSION["client_id"], $produit_id]);
    }
}

header("Location: pannier.php");
exit;
