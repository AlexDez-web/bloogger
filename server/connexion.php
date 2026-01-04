<?php

// Connexion

$server = "localhost";
$username = "root";
$password = "";
$database = "blogger";

// Connexion à la base de donnée
$connexion = new mysqli($server, $username, $password, $database);

// Verifier si la connexion la connexion est réussie

if ($connexion->connect_error){
    die ("Echec de connexion : ". $connexion->connect_error);
}else{
        echo "Connexion réussie";   
    };

?>
