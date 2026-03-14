<?php
require_once 'PDO.php';
if(isset($_POST['effe'])){
    if(!empty($_POST['nom'])||!empty($_POST['prenom'])||!empty($_POST['tele'])||!empty($_POST['ville'])||!empty($_POST['email'])||!empty($_POST['pass'])){
        $sql="INSERT INTO client(nom ,prenom,telephone,ville,email,password) VALUES (?,?,?,?,?,?)";
        $stm=$conn->prepare($sql);
        $stm->execute([$_POST["nom"],$_POST["prenom"],$_POST["tele"],$_POST["ville"],$_POST["email"],$_POST["pass"]]);
        header("location:connection.php");
    }else{
        echo 'remplire tout les cases';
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
    <form action="" method="post"  class="border rounded p-4 shadow bg-white" style="width:350px;">
        <div  style="width: 300px;">
            <h2 class="text-dark mb-1">Creer votre compte</h2>
        </div>
            <div class="mb-3">
                <input type="text"  class="form-control" placeholder="entre votre prenom" name="prenom" required>
            </div >
            <div class="mb-3">
                <input type="text"  class="form-control" placeholder="entre votre nom" name="nom" >
            </div>
            <div class="mb-3">
            <input type="numero"  class="form-control" placeholder="telephone" name="tele">
            </div> 
            <div class="mb-3">
                <input type="text"  class="form-control" placeholder="ville" name="ville">
            </div>
            <div class="mb-3">
                <input type="email"  class="form-control" placeholder="entre votre email" name="email">
            </div>
            <div class="mb-3">
                <input type="password"  class="form-control" placeholder="password" name="pass">
            </div>
            <div class="d-flex justify-content-between">
                <input type="submit" class="btn btn-primary" name="effe" value="effectuer">
            </div>

    </form>
</body>
</html>
