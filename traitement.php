<?php
session_start(); // Démarre la session pour gérer les messages d'erreur ou de succès

// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "marchand";

$conn = new mysqli($servername, $username, $password, $dbname);

// Vérification de la connexion à la base
if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}

// Vérification des données POST
if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = trim($_POST['email']);  // Nettoyer l'email
    $passwrd = trim($_POST['password']);  // Nettoyer le mot de passe

    // Requête pour récupérer l'utilisateur basé sur l'email
    $sql = "SELECT id_clint, passwrd FROM clients WHERE email = ?";
    $stmt = $conn->prepare($sql);  // Prépare la requête
    $stmt->bind_param("s", $email);  // Lier l'email dans la requête
    $stmt->execute();  // Exécuter la requête
    $result = $stmt->get_result();  // Récupérer le résultat de la requête

    if ($result->num_rows > 0) {  // Si l'email existe dans la base de données
        // Récupérer les données utilisateur
        $user = $result->fetch_assoc();  // Récupère l'utilisateur

        // Comparer le mot de passe envoyé avec le mot de passe stocké dans la base
        if (password_verify($passwrd == $user['password'])) {
            // Connexion réussie, stocker l'ID utilisateur dans la session
            $_SESSION['user_id'] = $user['id_client'];

            // Rediriger vers la page commandes.php (pas catalogue.php)
            header("Location: commande.php"); // Redirection vers la page des commandes
            exit();  // Important : arrêter l'exécution ici
        } else {
            // Mot de passe incorrect
            $_SESSION['error'] = "Mot de passe incorrect.";
            header("Location: connexion.php");  // Rediriger vers la page connexion
            exit();  // Important : arrêter l'exécution ici
        }
    } else {
        // Email non trouvé
        $_SESSION['error'] = "Adresse e-mail non trouvée.";
        header("Location: connexion.php");  // Rediriger vers la page connexion
        exit();  // Important : arrêter l'exécution ici
    }

    $stmt->close();
} else {
    // Si les champs sont manquants
    $_SESSION['error'] = "Veuillez remplir tous les champs.";
    header("Location: connexion.php");  // Rediriger vers la page connexion
    exit();  // Important : arrêter l'exécution ici
}

$conn->close();  // Fermer la connexion à la base de données
?>