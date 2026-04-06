<?php
include 'db.php'; // se trouve dans le même dossier "server"

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom     = $conn->real_escape_string($_POST['nom']);
    $email   = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contact_messages (nom, email, message) VALUES ('$nom', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../thanks.html");
        exit;
    } else {
        echo "❌ Erreur : " . $conn->error;
    }
}
$conn->close();
?>
