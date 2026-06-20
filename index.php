<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Articles en Vente</title>
    <style>
        /* Style global */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            color: #333;
        }

        /* Header */
        header {
            text-align: center;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.8); 
            margin-top: 10px;
        }

        header img {
            width: 100%;
            height: 300px; 
            object-fit: cover; 
        }

        nav {
            background: rgba(255, 234, 167, 0.8); /* Fond semi-transparent coordonné */
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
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

        header h1 {
            margin-top: 10px;
            font-size: 2.5rem;
            color: #2d3436; /* Gris sombre */
            background: rgba(255, 255, 255, 0.8); /* Fond clair */
            padding: 10px 20px;
            border-radius: 10px;
            display: inline-block;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .article-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); /* Colonnes flexibles */
            gap: 20px;
            padding: 40px;
            max-width: 1200px;
            margin: 20px auto;
            background: rgba(255, 255, 255, 0.9); /* Fond blanc légèrement transparent */
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .article {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .article img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 2px solid #ddd;
        }

        .article p {
            padding: 10px;
            font-size: 1.2rem;
            color: #333;
            font-weight: bold;
            background-color: #f9f9f9;
            text-align: center;
        }

        .article a {
            text-decoration: none;
            color: #007BFF;
        }

        .article a:hover {
            text-decoration: underline;
        }
        .article:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        /* Pied de page */
        footer {
            text-align: center;
            padding: 20px;
            background: rgba(255, 234, 167, 0.8); /* Fond coordonné */
            margin-top: 20px;
        }

        footer p {
            margin: 0;
            color: #333;
        }
    </style>
</head>
<body>
    <header>
        <img src="banniere2.JPG" alt="Bannière">
        <h1>ARTICLES DE VENTE</h1>
    </header>
    <nav>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="inscription.php">S'inscrire</a></li>
            <li><a href="connexion.php">Se connecter</a></li>
            
			<li><a href="catalogue.php">Voir le catalogue</a></li>
			<li><a href="tri.php">recherche</a></li>
        </ul>
    </nav>
    <div class="article-container">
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

// Requête pour récupérer les articles
$sql = "SELECT id, photo, prix, description FROM articles";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='article'>";
        echo "<img src='e-images/" . htmlspecialchars($row["photo"]) . "' alt='Article'>";
        echo "<p><strong>Prix :</strong> " . number_format($row["prix"], 2) . " FCFA</p>";
        echo "<a href='details.php?id=" . $row["id"] . "'>Détails</a>";
        echo "</div>";
    }
} else {
    echo "<p>Aucun article disponible.</p>";
}

$conn->close();
?>

    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 - Achetez moins cher chez Simbil</p>
    </footer>

</body>
</html>

