<?php
// TODO 1: Inclure le header
require_once 'includes/header.php';

// TODO 2: Initialiser le total
$total = 0;
?>


<div class="container my-4">
    <h1 class="mb-4">Mon Panier</h1>

    <!-- TODO 3: Vérifier si le panier est vide -->
    <?php if (empty($_SESSION['panier'])): ?>

        <div class="alert alert-info">
            Votre panier est vide.
            <a href="index.php" class="alert-link">Voir les produits</a>
        </div>

    <?php else: ?>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                    </tr>
                </thead>
                <tbody>

                    <!-- TODO 4: Boucler sur le panier -->
                    <?php foreach ($_SESSION['panier'] as $article): ?>
                        <?php
                            $sous_total = $article['price'] * $article['quantite'];
                            $total += $sous_total;
                        ?>
                        <tr>
                            <td>
                                <img
                                    src="<?= htmlspecialchars($article['thumbnail']) ?>"
                                    alt="<?= htmlspecialchars($article['title']) ?>"
                                    width="50"
                                    height="50"
                                    style="object-fit: cover;"
                                    class="me-2"
                                >
                                <?= htmlspecialchars($article['title']) ?>
                            </td>
                            <td><?= number_format($article['price'], 2) ?> €</td>
                            <td><?= $article['quantite'] ?></td>
                            <td><?= number_format($sous_total, 2) ?> €</td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total :</th>
                        <th><?= number_format($total, 2) ?> €</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- TODO 5: Boutons d'action -->
        <div class="d-flex justify-content-between mt-4">
            <a href="index.php" class="btn btn-secondary">
                ← Continuer les achats
            </a>

            <form method="POST" action="actions/vider_panier.php">
                <button type="submit" class="btn btn-danger">
                    Vider le panier
                </button>
            </form>
        </div>

    <?php endif; ?>
</div>

<!-- TODO 6: Inclure Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>