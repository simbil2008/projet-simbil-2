<?php
// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "marchand";

$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Récupérer les critères de recherche et de tri
$prix_min = isset($_POST['prix_min']) ? $_POST['prix_min'] : '';
$prix_max = isset($_POST['prix_max']) ? $_POST['prix_max'] : '';
$type = isset($_POST['type']) ? $_POST['type'] : '';

// Construire la requête SQL avec les filtres
$sql = "SELECT id, photo, description, prix, type FROM articles WHERE 1=1";

if ($prix_min) {
    $sql .= " AND prix >= " . intval($prix_min);
}
if ($prix_max) {
    $sql .= " AND prix <= " . intval($prix_max);
}
if ($type) {
    $sql .= " AND type = '" . $conn->real_escape_string($type) . "'";
}

$sql .= " ORDER BY prix ASC"; // Trier par prix par défaut

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue - Articles en Vente</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('images/images/fond_jaune.png');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            color:black;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: rgba(255, 255, 255, 0.8);
            padding: 10px 20px;
        }

        header h1 {
            margin: 0;
            font-size: 1.5rem;
            color: #2d3436;
        }

        .search-container {
            display: flex;
            align-items: center;
        }

        .search-container input, .search-container select {
            margin-left: 10px;
            padding: 6px;
            font-size: 0.9rem;
        }

        .search-container form {
            display: inline-block;
        }

        .article-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
			
        }

        .article {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .article img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .article h3 {
            margin: 10px 0;
            color: black;
        }

        .article p{
            margin: 10px 0;
            font-size: 1rem;
            color: black;
        }

        .article form {
            margin: 10px 0 20px;
        }

        .article form select, 
        .article form button {
            padding: 6px 10px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            cursor: pointer;
        }
	.article button {

		color:blue;
		
	}

        .article form button {
            background-color: #f39c12;
            color: white;
            border: none;
        }

        .article form button:hover {
            background-color: black;
        }

        footer {
            text-align: center;
            padding: 10px;
            background-color: rgba(255, 234, 167, 0.8);
            margin-top: 20px;
        }

        footer p {
            margin: 0;
            color: #333;
        }

        .search-message {
            margin-right: 20px;
            font-size: 1rem;
            color: #333;
        }

        .nav-links {
            display: flex;
            justify-content: flex-end;
            margin: 10px;
            gap: 10px;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-size: 0.8rem;
            padding: 4px 8px;
            background-color: rgba(243, 156, 18, 0.8);
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        .nav-links a:hover {
            background-color: rgba(243, 156, 18, 1);
        }

        .nav-links a:active {
            background-color: rgba(243, 156, 18, 0.6);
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
    </style>
</head>
<body>

<header>
    <h1>Catalogue d'Articles</h1>
    <div class="search-container">
        <p class="search-message">Faites vos recherches:</p>
        <form method="POST" action="catalogue.php">
            <input type="number" name="prix_min" placeholder="Prix Min" value="<?php echo htmlspecialchars($prix_min); ?>" />
            <input type="number" name="prix_max" placeholder="Prix Max" value="<?php echo htmlspecialchars($prix_max); ?>" />
            <input type="submit" value="Chercher" />
        </form>

        <form method="POST" action="catalogue.php">
            <select name="type">
                <option value="">Sélectionner le type</option>
                <option value="Electronique" <?php echo ($type == 'Electronique') ? 'selected' : ''; ?>>Electronique</option>
                <option value="Electroménager" <?php echo ($type == 'Electroménager') ? 'selected' : ''; ?>>Electroménager</option>
                <option value="Vêtement" <?php echo ($type == 'Vêtement') ? 'selected' : ''; ?>>Vêtement</option>
                <option value="Jouet" <?php echo ($type == 'Jouet') ? 'selected' : ''; ?>>Jouet</option>
            </select>
            <input type="submit" value="Trier" />
        </form>
    </div>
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

<div class="nav-links">
    <a href="index.php">Accueil</a>
    <a href="connexion.php">Se connecter</a>
</div>

<div class="article-container">
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $photo = !empty($row['photo']) ? 'e-images/' . $row['photo'] : 'e-images/default.jpg';
            echo "<div class='article'>";
            echo "<img src='$photo' alt='Article " . $row['id'] . "'>";
            echo "<h3>" . htmlspecialchars($row['description']) . "</h3>";
            echo "<p>Prix : " . number_format($row['prix'], 2) . " FCFA</p>";
            echo "<form method='post' action='panier.php'>";
            echo "<select name='quantite'>
                    <option value='1'>1</option>
                    <option value='2'>2</option>
                    <option value='3'>3</option>
                    <option value='4'>4</option>
                    <option value='5'>5</option>
                  </select>";
            echo "<input type='hidden' name='article_id' value='" . $row['id'] . "'>";
            echo "<button  type='submit'>Ajouter au panier</button>";
            echo "</form>";
            echo "</div>";
        }
    } else {
        echo "<p>Aucun article trouvé avec ces critères.</p>";
    }

    // Fermer la connexion
    $conn->close();
    ?>
</div>

<footer>
    <p>&copy; 2026 Vente en ligne - Achetez moins cher chez Simbil</p>
</footer>

</body>
</html>
