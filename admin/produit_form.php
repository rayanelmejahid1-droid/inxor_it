<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
exiger_admin();

// La fonction filter_input() : elle lit l'id de l'adresse et vérifie que c'est un entier.
// S'il y a un id, on modifie (Update), sinon on ajoute (Create).
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$produit = ['nom' => '', 'categorie_id' => '', 'description' => '', 'prix' => '', 'stock' => '0'];
$erreurs = [];

if ($id) {
    // La fonction prepare() : elle prépare une requête protégée contre l'injection SQL.
    $requete = $pdo->prepare('SELECT * FROM produits WHERE id = ?');
    $requete->execute([$id]);
    $produit = $requete->fetch();
    if (!$produit) {
        http_response_code(404);
        exit('Produit introuvable.');
    }
}

$categories = $pdo->query('SELECT id, nom FROM categories ORDER BY nom')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();
    $produit['nom'] = trim(champ('nom'));
    $produit['categorie_id'] = champ('categorie_id');
    $produit['description'] = trim(champ('description'));
    // La fonction str_replace() : elle accepte la virgule dans le prix.
    $produit['prix'] = str_replace(',', '.', trim(champ('prix')));
    $produit['stock'] = trim(champ('stock'));

    // La fonction mb_strlen() : elle compte les caractères.
    if ($produit['nom'] === '' || mb_strlen($produit['nom']) > 150) {
        $erreurs[] = 'Nom obligatoire (150 caractères maximum).';
    }
    // La fonction in_array() : elle vérifie que la catégorie existe.
    // La fonction array_column() : elle extrait la liste des id.
    if (!in_array((int) $produit['categorie_id'], array_column($categories, 'id'))) {
        $erreurs[] = 'Choisis une catégorie.';
    }
    // La fonction preg_match() : elle vérifie le format avec une expression régulière.
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $produit['prix'])) {
        $erreurs[] = 'Prix invalide.';
    }
    if (!preg_match('/^\d{1,9}$/', $produit['stock'])) {
        $erreurs[] = 'Stock invalide.';
    }

    if (!$erreurs) {
        $valeurs = [
            $produit['categorie_id'],
            $produit['nom'],
            $produit['description'],
            $produit['prix'],
            $produit['stock'],
        ];
        if ($id) {
            // UPDATE : modifie la ligne qui a cet id.
            $sql = 'UPDATE produits SET categorie_id = ?, nom = ?, description = ?, prix = ?, stock = ? WHERE id = ?';
            $valeurs[] = $id;
        } else {
            // INSERT : ajoute une nouvelle ligne.
            $sql = 'INSERT INTO produits (categorie_id, nom, description, prix, stock) VALUES (?, ?, ?, ?, ?)';
        }
        $pdo->prepare($sql)->execute($valeurs);
        // La fonction header() : elle redirige pour éviter un double envoi.
        header('Location: index.php');
        exit;
    }
}

$titre = ($id ? 'Modifier' : 'Ajouter') . ' un produit';
require __DIR__ . '/../includes/header.php';
?>
<h2><?= e($titre) ?></h2>
<?php foreach ($erreurs as $erreur): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endforeach; ?>
<form method="post">
    <input type="hidden" name="csrf" value="<?= e(jeton_csrf()) ?>">
    <p><label>Nom <input name="nom" value="<?= e($produit['nom']) ?>" required></label></p>
    <p><label>Catégorie
        <select name="categorie_id" required>
            <option value="">Choisir</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= $c['id'] == $produit['categorie_id'] ? 'selected' : '' ?>>
                    <?= e($c['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label></p>
    <p><label>Description <textarea name="description"><?= e($produit['description'] ?? '') ?></textarea></label></p>
    <p><label>Prix (DH) <input name="prix" value="<?= e((string) $produit['prix']) ?>" required></label></p>
    <p><label>Stock <input type="number" min="0" name="stock" value="<?= e((string) $produit['stock']) ?>" required></label></p>
    <button>Enregistrer</button>
</form>
<p><a href="index.php">Retour</a></p>
<?php require __DIR__ . '/../includes/footer.php'; ?>