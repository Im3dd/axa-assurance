<?php
$host = "localhost";
$user = "root"; // identifiant par défaut dans XAMPP/WAMP
$pass = "";     // mot de passe par défaut (vide dans XAMPP)
$db   = "axa";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
?>
