<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats de Recherche</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('images/images/fond_jaune.png');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            color: #333;
        }

        header {
            text-align: center;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.8);
        }

        header h1 {
            margin: 0;
            font-size: 2rem;
            color: #2d3436;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        table th {
            background-color: #f39c12;
            color: white;
        }

        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .search-bar {
            text-align: center;
            margin-top: 20px;
        }

        .search-bar input[type="text"] {
            padding: 10px;
            margin-right: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .search-bar button {
            background-color: #f39c12;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .search-bar button:hover {
            background-color: #e67e22;
        }
    </style>
</head>
<body>
    <header>
        <h1>Résultats de la Recherche</h1>
    </header>

    <!-- Formulaire de recherche (redirection vers recherche.php) -->
    <div class="search-bar">
        <form method="get" action="recherche.php">
            <input type="text" name="prix_min" placeholder="Prix Min (ex: 200000)" value="<?php echo isset($_GET['prix_min']) ? $_GET['prix_min'] : ''; ?>" required>
            <input type="text" name="prix_max" placeholder="Prix Max (ex: 500000)" value="<?php echo isset($_GET['prix_max']) ? $_GET['prix_max'] : ''; ?>" required>
            <button type="submit">Chercher</button>
        </form>
    </div>

    <!-- Table des résultats -->
    <table>
        <thead>
            <tr>
                <th>Nom de l'article</th>
                <th>Prix</th>
            </tr>
        </thead>
        <tbody>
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

            // Récupérer les valeurs de prix min et max
            $prix_min = isset($_GET['prix_min']) ? $_GET['prix_min'] : '';
            $prix_max = isset($_GET['prix_max']) ? $_GET['prix_max'] : '';

            // Validation de l'entrée pour les prix
            if (!is_numeric($prix_min) || !is_numeric($prix_max) || $prix_min <= 0 || $prix_max <= 0) {
                echo "<tr><td colspan='2'>Veuillez entrer des prix valides.</td></tr>";
            } else {
                // Requête pour récupérer les articles dans la plage de prix
                $sql = "SELECT description, prix FROM articles WHERE prix BETWEEN $prix_min AND $prix_max";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    // Affichage des résultats
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                        echo "<td>" . number_format($row['prix'], 2) . " FCFA</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='2'>Aucun article trouvé pour cette plage de prix.</td></tr>";
                }
            }

            // Fermer la connexion
            $conn->close();
            ?>
        </tbody>
    </table>
</body>
</html>
