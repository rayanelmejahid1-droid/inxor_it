<?php
// La fonction require_once : elle charge la connexion.
require_once __DIR__ . '/includes/db.php';

// La fonction query() : elle exécute une requête sans donnée du visiteur.
// INNER JOIN : assemble les produits et leurs catégories.
// La fonction fetchAll() : elle récupère toutes les lignes.
$produits = $pdo->query(
    'SELECT p.id, p.nom, p.prix, c.nom AS categorie
     FROM produits p
     INNER JOIN categories c ON p.categorie_id = c.id
     ORDER BY p.nom'
)->fetchAll();

$titre = 'Catalogue | INEXORA IT';
require __DIR__ . '/includes/header.php';
?>
<h2>Catalogue</h2>
<div class="grille">
<?php
// La boucle foreach : elle crée une carte par produit.
// La fonction number_format() : elle présente le prix.
// Paramètre GET : une valeur passée dans l'adresse, ici id.
foreach ($produits as $produit): ?>
    <article class="carte">
        <h3><?= e($produit['nom']) ?></h3>
        <p><?= e($produit['categorie']) ?></p>
        <p><strong><?= number_format((float) $produit['prix'], 2, ',', ' ') ?> DH</strong></p>
        <p><a href="produit.php?id=<?= (int) $produit['id'] ?>">Voir le détail</a></p>
    </article>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>