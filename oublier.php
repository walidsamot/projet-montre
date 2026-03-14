<?php
session_start();
require_once "PDO.php";
if(isset($_POST['valid'])){
    if(!empty($_POST['nom'])||!empty($_POST['prenom'])||!empty($_POST['tele'])||!empty($_POST['email'])){
        $stm=$conn->prepare("SELECT * FROM client where nom=? and prenom=? and telephone=? and email=? ");
        $stm->execute([$_POST['nom'],$_POST['prenom'],$_POST['tele'],$_POST['email']]);
        $user=$stm->fetch(PDO::FETCH_ASSOC);
        if($user){
            $_SESSION['user_id']=$user['id'];
            header("location:changer.php");
        }else{
            echo' <div class="alert alert-danger" role="alert">les cases sans vide ou une case est incorrect</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="d-flex justify-content-center align-items-center" style="min-height:100vh;">
        <form action="" method="post" class="border rounded p-4 shadow bg-white" style="width:350px;">
        <div  style="width: 300px;">
            <h2 class="text-dark mb-1">Verifier les donnes </h2>
        </div>
            <div class="mb-3">
                <input type="text" class="form-control" placeholder="nom" name="nom" required>
            </div>
            <div class="mb-3">
                <input type="text" class="form-control" placeholder="prenom" name="prenom" required>
            </div>
            <div class="mb-3">
                <input type="numero" class="form-control" placeholder="telephone" name="tele" required>
            </div>
            <div class="mb-3">
                <input type="email" class="form-control" name="email" placeholder="email" required>
            </div>
            <div class="d-flex justify-content-between">
                <input type="submit" class="btn btn-success" name="valid" value="valider">
            </div>
        </form>
    </div>
</body>
</html>