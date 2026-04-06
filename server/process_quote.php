<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom         = $conn->real_escape_string($_POST['nom']);
    $email       = $conn->real_escape_string($_POST['email']);
    $telephone   = $conn->real_escape_string($_POST['telephone']);
    $typeVehicule= $conn->real_escape_string($_POST['type_vehicule']);
    $marque      = $conn->real_escape_string($_POST['marque']);
    $modele      = $conn->real_escape_string($_POST['modele']);
    $annee       = $conn->real_escape_string($_POST['annee']);
    $message     = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO devis (nom, email, telephone, type_vehicule, marque, modele, annee, message)
            VALUES ('$nom', '$email', '$telephone', '$typeVehicule', '$marque', '$modele', '$annee', '$message')";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../thanks.html");
        exit;
    } else {
        echo "❌ Erreur : " . $conn->error;
    }
}
$conn->close();
?>
