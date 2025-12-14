<?php
// TODO 1: Démarrer la session PHP
session_start();

// TODO 2: Initialiser le panier dans $_SESSION s'il n'existe pas
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// TODO 3: Calculer le nombre total d'articles dans le panier
// Chaque élément du panier contient une clé 'quantite'
$quantites = array_column($_SESSION['panier'], 'quantite');
$nombre_articles = array_sum($quantites);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Boutique en Ligne</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <!-- Marque -->
            <a class="navbar-brand" href="index.php">Ma Boutique</a>

            <!-- Bouton mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Produits</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="panier.php">
                            <i class="bi bi-cart"></i>
                            Panier
                            <?php if ($nombre_articles > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?= $nombre_articles ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>