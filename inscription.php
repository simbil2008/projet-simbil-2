<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff; /* Fond de la page en blanc */
            color: #333; /* Texte gris foncé */
        }
        
        nav ul {
            display: flex;
            justify-content: center;
            list-style: none;
            margin: 0;
            padding: 10px 0;
        }

        nav ul li {
            margin: 0 15px;
        }

        nav ul li a {
            text-decoration: none;
            color: #d35400; /* Orange doux */
            font-size: 16px;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 4px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        nav ul li a:hover {
            background-color: #fab1a0; /* Léger changement de couleur */
            color: #fff;
        }


        h1 {
            text-align: center;
            color:   rgba(255, 234, 167, 0.8); /* Couleur du titre en gris foncé */
            margin-top: 30px;
        }

        form {
            max-width: 400px;
            margin: 50px auto;
            background: #fff; /* Fond du formulaire en blanc */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Ombre douce pour le formulaire */
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #4f4f4f; /* Couleur des labels en gris foncé */
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd; /* Bordure grise claire */
            border-radius: 5px;
            font-size: 14px;
            background-color: #fff; /* Fond des champs en blanc */
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #4CAF50; /* Bordure verte au focus */
            outline: none;
        }

        button {
            display: block;
            width: 100%;
            background-color: rgba(255, 234, 167, 0.8); /* Fond du bouton jaune clair avec transparence */
            color: #4f4f4f; /* Texte du bouton en gris foncé */
            font-size: 16px;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background-color: rgba(255, 234, 167, 1); /* Jaune un peu plus intense au survol */
        }

        .container {
            text-align: center;
            margin-top: 10px;
        }

        .container a {
            color: #4CAF50; /* Lien en vert */
            text-decoration: none;
        }

        .container a:hover {
            text-decoration: underline;
        }
		
		</style>
		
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

// Vérification des données POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $adresse = trim($_POST['adress']);
    $villle = trim($_POST['ville']);
    $email = trim($_POST['email']);
    $plainPassword = trim($_POST['passwrd']);

    // Vérifier si l'email est déjà utilisé
    $checkEmail = "SELECT id FROM clients WHERE email = ?";
    $stmt = $conn->prepare($checkEmail);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "Cet email est déjà enregistré.";
    } else {
        // Hachage du mot de passe
        $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

        // Insertion dans la base de données
        $insertSql = "INSERT INTO clients (nom, prenom, adresse, email, passwrd) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertSql);
        $stmt->bind_param("ssssss",$nom, $prenom, $adresse, $villle, $email, $hashedPassword);

        if ($stmt->execute()) {
            echo "Inscription réussie. Vous pouvez maintenant <a href='connexion.php'>vous connecter</a>.";
        } else {
            echo "Erreur lors de l'inscription : " . $conn->error;
        }
    }

    $stmt->close();
}

$conn->close();
?>


    
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="inscription.php">S'inscrire</a></li>
            <li><a href="connexion.php">Se connecter</a></li>
            
			<li><a href="catalogue.php">Voir le catalogue</a></li>
						<li><a href="tri.php">recherche</a></li>
        </ul>
    </nav>
    <h1>Inscription des clients</h1>
    <form method="post" action="insertion.php">
        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" placeholder="Entrez votre nom" required>

        <label for="prenom">Prénom :</label>
        <input type="text" name="prenom" id="prenom" placeholder="Entrez votre prénom" required>

        <label for="adresse">Adresse :</label>
        <input type="text" name="adresse" id="adresse" placeholder="Entrez votre adresse" required>

        <label for="ville">Ville :</label>
        <input type="text" name="ville" id="ville" placeholder="Entrez votre ville" required>

        <label for="email">Email :</label>
        <input type="email" name="email" id="email" placeholder="Entrez votre email" required>

        <label for="passwrd">Mot de passe :</label>
        <input type="password" name="passwrd" id="passwrd" placeholder="Entrez votre mot de passe" required>

        <button type="submit">S'inscrire</button>
    </form>

    <div class="container">
        <p>Déjà inscrit ? <a href="connexion.php">Connectez-vous ici</a></p>
    </div>
</body>
</html>



