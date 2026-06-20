<?php
session_start();

// Initialiser le panier s'il n'existe pas
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// Si un article est ajouté depuis le formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $article_id = $_POST['article_id'];
    $quantite = intval($_POST['quantite']);

    // Connexion à la base de données
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "marchand";
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Échec de la connexion : " . $conn->connect_error);
    }

    // Récupérer les détails de l'article
    $sql = "SELECT id, description, prix FROM articles WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $article_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $article = $result->fetch_assoc();

        // Vérifier si l'article existe déjà dans le panier
        if (isset($_SESSION['panier'][$article_id])) {
            $_SESSION['panier'][$article_id]['quantite'] += $quantite;
        } else {
            $_SESSION['panier'][$article_id] = [
                'description' => $article['description'],
                'prix' => $article['prix'],
                'quantite' => $quantite,
            ];
        }
    }

    $stmt->close();
    $conn->close();
}

// Si un article est supprimé
if (isset($_GET['supprimer'])) {
    $article_id = $_GET['supprimer'];
    unset($_SESSION['panier'][$article_id]);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre Panier</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f7f7f7;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #f39c12;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        table th {
            background-color: #f39c2;
           
           
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            background-color: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn:hover {
            background-color: #c0392b;
        }

        .total {
            text-align: right;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Votre Panier</h1>

        <?php if (!empty($_SESSION['panier'])): ?>
            <table>
                <thead>
                    <tr>
                        <th>Article</th>
                        <th>Prix Unitaire (FCFA)</th>
                        <th>Quantité</th>
                        <th>Total (FCFA)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total_general = 0;

                    foreach ($_SESSION['panier'] as $id => $article):
                        $total_article = $article['prix'] * $article['quantite'];
                        $total_general += $total_article;
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($article['description']) ?></td>
                            <td><?= number_format($article['prix'], 2) ?></td>
                            <td><?= $article['quantite'] ?></td>
                            <td><?= number_format($total_article, 2) ?></td>
                            <td>
                                <a href="panier.php?supprimer=<?= $id ?>" class="btn">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total">
                Total Général : <?= number_format($total_general, 2) ?> FCFA
            </div>
        <?php else: ?>
            <p>Votre panier est vide.</p>
        <?php endif; ?>

        <div style="margin-top: 20px; text-align: center;">
            <a href="catalogue.php" class="btn" style="background-color: #27ae60;">Continuer vos achats</a>
        </div>
    </div>
</body>
</html>
