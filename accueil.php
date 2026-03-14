<?php
require_once "PDO.php";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Montres Hommes - Watchpower</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <style>
    body {
      background-color: white;
      margin: 0; padding: 0;
    }
    .nav-link {
      color: gray !important;
    }
    .banner-container img {
      max-height: 400px;
      object-fit: cover;
      border-radius: 10px;
    }
    .card-img-top {
      height: 250px;
      object-fit: cover;
    }
    .image-hover-wrapper {
      overflow: hidden;
      height: 250px;
      background: #f8f9fa;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }
    .image-hover {
      width: 100%;
      height: 100%;
      object-fit: contain;
      transition: transform 0.4s ease;
    }
    .image-hover:hover {
      transform: scale(1.1);
    }
    .card {
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: 1px solid #ddd;
    }
    .card:hover {
      transform: scale(1.05);
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
    }
    .btn-details {
      background: linear-gradient(45deg, #FFD700, #FFA500);
      color: white;
      border: none;
      border-radius: 8px;
      padding: 10px 20px;
      font-weight: 600;
      transition: all 0.3s ease;
      width: 100%;
      font-size: 1.1rem;
      text-decoration: none;
      display: inline-block;
    }
    .btn-details:hover {
      background: linear-gradient(45deg, #FFC107, #FF8C00);
      transform: scale(1.05);
      color: white;
      text-decoration: none;
    }
    .fw-bold.text-success {
      color: #228B22 !important;
      font-size: 1.2rem;
    }
  </style>
</head>
<body>

<?php require_once "navbar.html"; ?>

<div class="banner-container my-4">
  <img src="photo/e4e63f99c9fea3f57263df71afd40e5d.jpg" class="img-fluid w-100" alt="Promo" />
</div>


<div class="text-center py-4">
  <h2 class="fw-bold" style="color: #003366;">Montres Hommes</h2>
  <p class="text-muted fs-5">
    Parcourez notre collection de montres hommes au Maroc. Des modèles robustes, élégants et polyvalents qui complètent votre style au quotidien.
  </p>
</div>

<div class="container py-4">
  <div class="row g-4">

    <?php
    $get = "SELECT * FROM produit";
    $stmt = $conn->query($get);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      echo "<div class='col-md-4'>";
      echo "<div class='card h-100'>";
      echo "<div class='image-hover-wrapper'>";
      echo "<img src='{$row['img']}' class='card-img-top image-hover' alt='Produit' />";
      echo "</div>";
      echo "<div class='card-body text-center'>";
      echo "<h5 class='card-title'>{$row['nom']}</h5>";
      echo "<p class='fw-bold text-success'>{$row['prix']} DH</p>";
      echo "<a href='afficher.php?id={$row['id']}' class='btn-details'>Détails <i class='bi bi-arrow-right'></i></a>";
      echo "</div>";
      echo "</div>";
      echo "</div>";
    }
    ?>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

