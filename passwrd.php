<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "marchand";

// Connexion à la base
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}

// Récupérer tous les utilisateurs
$sql = "SELECT id, passwrd FROM clients";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    $passwrd = $row['passwrd'];

    // Vérifier si le mot de passe est déjà haché
    if (!password_get_info($passwrd)['algo']) {
        // Hacher le mot de passe
        $hashedPassword = password_hash($passwrd, PASSWORD_DEFAULT);

        // Mettre à jour le mot de passe haché dans la base
        $updateSql = "UPDATE clients SET passwrd = ? WHERE id = ?";
        $stmt = $conn->prepare($updateSql);
        $stmt->bind_param("si", $hashedPassword, $id);
        $stmt->execute();
        $stmt->close();
    }
}

echo "Tous les mots de passe non hachés ont été mis à jour.";
$conn->close();
?>
