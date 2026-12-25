<?php

$host = "db";
$database = "mediatheque";
$user = "root";
$password = "root123";

$dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";

try{
    $conn = new PDO($dsn , $user , $password);
      $conn->setAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully";

}catch(PDOException $e){

die("Erreur de connexion" . $e->getMessage());

}