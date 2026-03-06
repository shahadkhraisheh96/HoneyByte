<?php
$pdo=new PDO('mysql:host=localhost;port=3306;dbname=HoneyByte','root','');
try{
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
session_start();
}catch(PDOException $e){
    echo'Faild'.$e->getMessage();
}


?>