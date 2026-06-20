<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tri des Articles</title>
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

        select, button {
            padding: 10px;
            margin: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f39c12;
            color: white;
            cursor: pointer;
        }

        select {
            width: 200px;
        }

        button:hover {
            background-color: #e67e22;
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
    </style>
</head>
<body>
    <header>
        <h1>Tri des Articles par Type</h1>
		<nav>
		<li><a href="catalogue.php">Voir le catalogue</a></li>
			</nav>
    </header>

    <!-- Formulaire de tri -->
    <div class="search-bar" style="text-align: center;">
        <form method="get" action="tri.php">
            <label for="type">Sélectionnez un type d'article :</label>
            <select name="type" id="type" required>
                <option value="">-- Choisissez un type --</option>
                <option value="Electronique">Electronique</option>
                <option value="Electromenager">Electroménager</option>
                <option value="Vetement">Vêtement</option>
                <option value="Jouet">Jouet</option>
            </select>
            <button type="submit">Trier</button>
        </form>
    </div>

    <!-- Table des résultats du tri -->
    <table>
        <thead>
            <tr>
                <th>Nom de l'article</th>
                <th>Type</th>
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

            // Récupérer le type sélectionné depuis le formulaire
            $type = isset($_GET['type']) ? $_GET['type'] : '';

            // Afficher les résultats seulement si un type a été sélectionné
            if ($type != '') {
                // Requête pour récupérer les articles du type sélectionné
                $sql = "SELECT description, type, prix FROM articles WHERE type = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('s', $type);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    // Affichage des résultats
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['type']) . "</td>";
                        echo "<td>" . number_format($row['prix'], 2) . " FCFA</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>Aucun article trouvé pour ce type.</td></tr>";
                }
            }

            // Fermer la connexion
            $conn->close();
            ?>
        </tbody>
    </table>
</body>
</html>
