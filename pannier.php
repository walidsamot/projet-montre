<?php
session_start();
require_once("PDO.php");
require_once("navbar.html");

$sql = "SELECT * FROM produit 
        JOIN pannier ON produit.id = pannier.produitId 
        WHERE clientId = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$_SESSION["client_id"]]);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Panier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">🛒 Mon Panier</h2>

    <form action="mettre_a_jour.php" method="post">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Nom Produit</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produits as $produit): 
                        $sous_total = $produit['prix'] * $produit['quantite'];
                        $total += $sous_total;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($produit['nom']) ?></td>
                        <td><?= number_format($produit['prix'], 2) ?> Dh</td>
                        <td style="width: 120px;">
                            <input type="number" name="quantites[<?= $produit['produitId'] ?>]" 
                                   value="<?= $produit['quantite'] ?>" min="1" class="form-control">
                        </td>
                        <td><?= number_format($sous_total, 2) ?> Dh</td>
                        <td>
                            <a href="supprimer.php?id=<?= $produit['produitId'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
                               Supprimer
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-3">
            <h4>Total Général: <span class="text-success"><?= number_format($total, 2) ?> Dh</span></h4>
            <button type="submit" class="btn btn-primary">Mettre à jour les quantités</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
