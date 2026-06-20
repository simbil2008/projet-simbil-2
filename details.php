<?php
// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "marchand";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}

// Vérification de l'ID dans l'URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Requête pour récupérer les détails de l'article
    $sql = "SELECT photo, description, prix FROM articles WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $article = $result->fetch_assoc();
    } else {
        echo "Article introuvable.";
        exit;
    }

    $stmt->close();
} else {
    echo "Aucun article spécifié.";
    exit;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'article</title>
    <style>
        /* Style global */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('images/images/fond_jaune.png'); /* Fond de page */
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            color: #333;
        }

        /* Conteneur principal */
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: rgba(255, 255, 255, 0.9); /* Fond blanc légèrement transparent */
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        /* Image de l'article */
        .article-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 2px solid #ddd;
        }

        /* Détails de l'article */
        .details {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        .details strong {
            color: #d35400; /* Couleur orange */
        }

        /* Boutons */
        .btn {
            text-decoration: none;
            display: inline-block;
            padding: 10px 20px;
            font-size: 1rem;
            font-weight: bold;
            color: #fff;
            background-color: #d35400; /* Orange */
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #e67e22; /* Orange clair */
        }

        .btn-back {
            background-color: #3498db; /* Bleu */
        }

        .btn-back:hover {
            background-color: #2980b9; /* Bleu foncé */
        }

        /* Footer */
        footer {
            text-align: center;
            margin-top: 20px;
            padding: 10px;
            background: rgba(255, 234, 167, 0.8); /* Fond coordonné */
            border-radius: 5px;
        }

        footer p {
            margin: 0;
            color: #333;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Détails de l'article</h1>
        <img src="e-images/<?= htmlspecialchars($article['photo']) ?>" alt="Image de l'article" class="article-image">
        <div class="details">
            <p><strong>Description :</strong> <?= htmlspecialchars($article['description']) ?></p>
            <p><strong>Prix :</strong> <?= number_format($article['prix'], 2) ?> FCFA</p>
        </div>
        <a href="index.php" class="btn btn-back">Retour à l'accueil</a>
	<Nav><li><a href="catalogue.php">passser au commande</a></li></Nav>
    </div>

    <footer>
        <p>&copy; 2026 - Tous droits réservés chez Goukouni</p>
    </footer>

</body>
</html>
