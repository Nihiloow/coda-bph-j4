<?php

// Connexion à la base de données
$host = "localhost";
$port = "3306";
$dbname = "sqlintro";
$connexionString = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";

$user = "root";
$password = "demopma";

$db = new PDO(
    $connexionString,
    $user,
    $password
);

?>