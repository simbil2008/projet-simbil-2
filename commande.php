<?php
// Démarrage de la session pour accéder au panier
session_start();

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

// Si le panier est vide, afficher un message
if (!isset($_SESSION['panier']) || empty($_SESSION['panier'])) {
    echo "<p class='alert'>Votre panier est vide. Veuillez ajouter des articles.</p>";
    exit();
}

// Calcul du total
$total_panier = 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande - Votre Panier</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: background-color: rgba(255, 255, 255, 0.8);
            margin: 0;
            padding: 0;
			color: #333;
        }

        header {
            background-color:#f39c12; 
            color: white;
            padding: 10px 0;
            text-align: center;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ddd;
			color: #333;
        }

        th, td {
            padding: 15px;
            text-align: center;
			color: #333;
        }

        th {
            background-color:#f39c12;
        }

        tr:nth-child(even) {
            background-color: white;
        }

        .total {
            text-align: right;
            font-size: 1.2em;
            margin-right: 20%;
        }

        .alert {
            color: red;
            font-weight: bold;
            text-align: center;
            margin-top: 20px;
        }

        .submit-btn {
            background-color: #f39c12;
            color: white;
            padding: 10px 20px;
            font-size: 1.1em;
            border: none;
            cursor: pointer;
            margin: 20px auto;
            display: block;
            width: 200px;
            text-align: center;
        }

        .submit-btn:hover {
            background-color: #f39c12;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }

    </style>
</head>
<body>

    <header>
        <h1>Votre Panier</h1>
    </header>

    <div class="container">
        <h2>Articles dans votre panier</h2>

        <table>
            <thead>
                <tr>
                    <th>Nom de l'article</th>
                    <th>Quantité</th>
                    <th>Prix Unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Affichage des articles dans le panier
                foreach ($_SESSION['panier'] as $id_article => $article) {
                    // Récupération des informations de l'article depuis la base de données
                    $sql = "SELECT nom, prix FROM articles WHERE id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $id_article);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $article_data = $result->fetch_assoc();

                    $nom_article = $article_data['nom'];
                    $prix_unitaire = $article_data['prix'];
                    $quantite = $article['quantite'];
                    $total_article = $prix_unitaire * $quantite;

                    // Ajouter au total du panier
                    $total_panier += $total_article;
                    ?>

                    <tr>
                        <td><?php echo htmlspecialchars($nom_article); ?></td>
                        <td><?php echo $quantite; ?></td>
                        <td><?php echo $prix_unitaire . " FCFA"; ?></td>
                        <td><?php echo $total_article . " FCFA"; ?></td>
                    </tr>

                    <?php
                }
                ?>
            </tbody>
        </table>

        <p class="total">Total de votre commande: <?php echo $total_panier . " FCFA"; ?></p>

        <!-- Formulaire de validation de commande -->
        <form method="POST" action="valider.php">
            <input type="submit" class="submit-btn" value="Valider la commande">
        </form>
    </div>

</body>
</html>

<?php
// Fermer la connexion à la base de données
$conn->close();
?>
