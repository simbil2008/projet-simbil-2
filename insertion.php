<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données envoyées depuis le formulaire
    $nom = $_POST['nom'] ?? null;
    $prenom = $_POST['prenom'] ?? null;
    $adresse = $_POST['adresse'] ?? null;
    $ville = $_POST['ville'] ?? null;
    $email = $_POST['email'] ?? null;
    $passwrd = $_POST['passwrd'] ?? null;

    // Vérifier que tous les champs sont remplis
    if ($nom && $prenom && $adresse && $ville && $email && $passwrd) {
        try {
            // Connexion à la base de données
            $pdo = new PDO('mysql:host=localhost;dbname=marchand', 'root', '');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Préparer et exécuter la requête d'insertion
            $stmt = $pdo->prepare("
                INSERT INTO clients (nom, prenom, adresse, ville, email, passwrd)
                VALUES (:nom, :prenom, :adresse, :ville, :email, :passwrd)
            ");
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':prenom', $prenom);
            $stmt->bindParam(':adresse', $adresse);
            $stmt->bindParam(':ville', $ville);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':passwrd', $passwrd);

            if ($stmt->execute()) {
                echo "<p>Inscription réussie !</p>";
                echo "<a href='inscription.php'>Retour au formulaire</a>";
            } else {
                echo "<p>Erreur lors de l'inscription. Veuillez réessayer.</p>";
            }
        } catch (PDOException $e) {
            echo "<p>Erreur lors de l'inscription : " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p>Veuillez remplir tous les champs.</p>";
    }
} else {
    echo "<p>Accès non autorisé.</p>";
}
?>
