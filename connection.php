<?php 
session_start();
require_once 'PDO.php';
if(isset($_POST['valide'])){
    if(!empty($_POST['email']) || !empty($_POST['pass'])){
        $stm=$conn->prepare("SELECT * FROM client where email=? and password=?");
        $stm->execute([$_POST['email'],$_POST['pass']]);
        $user=$stm->fetch(PDO::FETCH_ASSOC);
        if($user){
            $_SESSION['client_id']=$user['id'];
            header("location:accueil.php");
        }else{
            echo '<div class="alert alert-danger" role="alert">email ou mot de passe incorect</div>  ';
        }
       
        
    }else{
        echo 'remplir les cases';
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

</head>
<body class="bg-light">
   <div class="d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <form action="" method="post" class="border rounded p-4 shadow bg-white" style="width:350px;">
        <div class="borderrounded p-4 shadow bg-white" style="width: 300px;">
            <h2 class="text-primary mb-1">Bienvenu</h2>
            <p class="text-muted" style="font-size:14px;">Connectez-vous a ton compte</p>
        </div><br>
        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
            <input type="email" class="form-control" placeholder="Email" name="email" required></div>
        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-key-fill"></i></span>       
            <input type="password" class="form-control" placeholder="Mot de passe" name="pass" required></div>
        <div class="mb-3 text-end">
        <a href="oublier.php" class="text-decoration-none text-primary">mode passe oubie ?</a></div>
        <div class="d-flex justify-content-between">
        <input type="submit" value="valide" name="valide" class="btn btn-primary">
        <a href="creer.php" name="creer" class="btn btn-dark">Creer un compte</a>
   </form>
</html>