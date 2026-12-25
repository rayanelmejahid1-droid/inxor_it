<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
// La fonction exiger_admin() : elle bloque les non-administrateurs.
exiger_admin();

// Read (lecture) : on affiche tous les produits.
$produits = $pdo->query('SELECT id, nom, prix, stock FROM produits ORDER BY nom')->fetchAll();

$titre = 'Administration | INEXORA IT';
require __DIR__ . '/../includes/header.php';
?>
<h2>Administration des produits</h2>
<p><a href="produit_form.php">Ajouter un produit</a></p>
<table>
    <tr><th>Nom</th><th>Prix (DH)</th><th>Stock</th><th>Actions</th></tr>
    <?php
    // La boucle foreach : elle crée une ligne par produit.
    foreach ($produits as $p): ?>
    <tr>
        <td><?= e($p['nom']) ?></td>
        <td><?= e((string) $p['prix']) ?></td>
        <td><?= (int) $p['stock'] ?></td>
        <td>
            <a href="produit_form.php?id=<?= (int) $p['id'] ?>">Modifier</a>
            <?php // La fonction confirm() (JavaScript) : elle demande une confirmation. ?>
            <form method="post" action="supprimer.php" class="inline"
                  onsubmit="return confirm('Supprimer ce produit ?')">
                <input type="hidden" name="csrf" value="<?= e(jeton_csrf()) ?>">
                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                <button>Supprimer</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../includes/footer.php'; ?>