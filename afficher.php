<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<?php
require_once "PDO.php";
$stm=$conn->prepare("SELECT * FROM produit where id=?");
$stm->execute([$_GET['id']]);
$fetch=$stm->fetch(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        .detail-img {
        max-height: 500px;   
        object-fit:cover;
        }
    </style>
</head>
<body>
    



<?php
require_once "navbar.html";
echo "<div class='container my-5'>";
echo" <div class='row align-items-center'>";
    
    
    echo"   <div class='col-md-6 text-center'>";
    echo  "<img src='".$fetch['img']."' alt='Montre' class='img-fluid detail-img'>";
    echo"</div>";
    
   
    echo"<div class='col-md-6'>";
   echo "<h2>" .$fetch['nom']."</h2>";
    echo  "<h4 class='text-success'>".$fetch['prix']." DH</h4>";
    echo  "<p>".$fetch['description']."</p>";
         
    echo "<a href='ajouterPannier.php?id=$fetch[id]' class='btn btn-outline-dark w-100 px-5 py-3 fw-bold'><i class='bi bi-cart-fill'></i> Ajouter au panier</a>";
    

    echo"</div>";
    echo"</div>";
    echo"</div>";
    
?>
   
   
    
</body>
</html>