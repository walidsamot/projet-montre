<?php
$host='localhost';
$user='root';
$password='';
$db='projet';
$port=3307;

try{
    $conn=new PDO("mysql:host=$host;dbname=$db;port=$port",$user,$password);
    $conn->SetAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    
   
}
   catch(Exeption $e)
   {
       echo' erreur de connexion'.$e->getMessage();
   }
  
      
  
?>