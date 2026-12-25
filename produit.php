<?php
require_once __DIR__ . '/includes/db.php';

// La fonction filter_input() : elle vérifie que id est un nombre entier.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$produit = false;

if ($id) {
    // Les fonctions prepare() et execute() : elles envoient la requête et la valeur séparément.
    // Injection SQL : une attaque qui modifie une requête ; la requête préparée l'empêche.
    $requete = $pdo->prepare('SELECT * FROM produits WHERE id = ?');
    $requete->execute([$id]);
    // La fonction fetch() : elle récupère une seule ligne.
    $produit = $requete->fetch();
}

// La fonction http_response_code() : elle signale ici une page introuvable.
if (!$produit) {
    http_response_code(404);
}

$titre = 'Détail du produit | INEXORA IT';
require __DIR__ . '/includes/header.php';
?>
<?php if ($produit): ?>
    <h2><?= e($produit['nom']) ?></h2>
    <p><?= e($produit['description'] ?? 'Aucune description pour le moment.') ?></p>
    <p><strong><?= number_format((float) $produit['prix'], 2, ',', ' ') ?> DH</strong></p>
    <p>Stock : <?= (int) $produit['stock'] ?></p>
<?php else: ?>
    <p>Produit introuvable.</p>
<?php endif; ?>
<p><a href="catalogue.php">Retour au catalogue</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>