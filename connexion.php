<?php
session_start(); // Démarre la session pour afficher les messages d'erreur ou de succès
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff;
            color: #333;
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
            color: #4f4f4f;
            margin-top: 30px;
        }
        form {
            max-width: 400px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #4f4f4f;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            background-color: #fff;
        }
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: rgba(255, 234, 167, 0.8);
            outline: none;
        }
        button {
            display: block;
            width: 100%;
            background-color: rgba(255, 234, 167, 0.8);
            color: #4f4f4f;
            font-size: 16px;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background-color: rgba(255, 234, 167, 1);
        }
        .container {
            text-align: center;
            margin-top: 10px;
        }
        .container a {
            color: rgba(255, 234, 167, 0.8);
            text-decoration: none;
        }
        .container a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Se connecter</h1>

    <?php
    if (isset($_SESSION['error'])) {
        echo "<p style='color: red;'>" . $_SESSION['error'] . "</p>";
        unset($_SESSION['error']); // Effacer l'erreur après affichage
    }
    ?>
    <nav>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="inscription.php">S'inscrire</a></li>
            <li><a href="connexion.php">Se connecter</a></li>
            
			<li><a href="catalogue.php">Voir le catalogue</a></li>
						<li><a href="tri.php">recherche</a></li>
        </ul>
    </nav>

    <form method="post" action="traitement.php">
        <label for="email">Email :</label>
        <input type="email" name="email" id="email" placeholder="Entrez votre email" required>

        <label for="passwrd">Mot de passe :</label>
        <input type="password" name="passwrd" id="passwrd" placeholder="Entrez votre mot de passe" required>

        <button type="submit">Se connecter</button>
    </form>

    <div class="container">
        <p>Pas encore inscrit ?  <a href="inscription.php">S'inscrire</a></p>
    </div>
</body>
</html>
