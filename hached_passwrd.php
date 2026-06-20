<?php
// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "marchand";

$conn = new mysqli($servername, $username, $password, $dbname);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}

// Récupérer les mots de passe en clair
$sql = "SELECT id, passwrd FROM clients";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = $row['id'];
        $plainPassword = $row['passwrd'];

        // Hachage du mot de passe
        $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

        // Mise à jour du mot de passe dans la base
        $updateSql = "UPDATE clients SET passwrd = ? WHERE id = ?";
        $stmt = $conn->prepare($updateSql);
        $stmt->bind_param("si", $hashedPassword, $id);

        if ($stmt->execute()) {
            echo "Mot de passe de l'utilisateur avec ID $id haché avec succès.<br>";
        } else {
            echo "Erreur lors de la mise à jour pour l'utilisateur avec ID $id : " . $conn->error . "<br>";
        }

        $stmt->close();
    }
} else {
    echo "Aucun utilisateur trouvé dans la base de données.";
}

$conn->close();
?>
