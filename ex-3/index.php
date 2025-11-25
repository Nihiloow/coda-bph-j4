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


// Préparation et exécution de la requête SQL avec un paramètre nommé

$query = $db->prepare( 'INSERT INTO users (username, email, job) VALUES ("Batman", "bruce@wayne.com", 3);');
$query->execute();
var_dump($query->fetchAll(PDO::FETCH_ASSOC));

?>