<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/auth.php';

$nom = '';
$email = '';
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();
    // La fonction trim() : elle enlève les espaces au début et à la fin.
    $nom = trim(champ('nom'));
    $email = trim(champ('email'));
    $mdp = champ('mot_de_passe');

    // Validation côté serveur : PHP vérifie les données avant de les enregistrer.
    // La fonction mb_strlen() : elle compte les caractères.
    if ($nom === '' || mb_strlen($nom) > 100) {
        $erreurs[] = 'Le nom est obligatoire (100 caractères maximum).';
    }
    // La fonction filter_var() : elle vérifie le format de l'email.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
        $erreurs[] = 'Email invalide.';
    }
    if (mb_strlen($mdp) < 8) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if (!$erreurs) {
        try {
            // La fonction password_hash() : elle transforme le mot de passe en empreinte.
            // Requête préparée : protège contre l'injection SQL.
            $requete = $pdo->prepare('INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)');
            $requete->execute([$nom, $email, password_hash($mdp, PASSWORD_DEFAULT)]);
            // La fonction header() : elle redirige vers une autre page.
            header('Location: connexion.php?inscrit=1');
            exit;
        } catch (PDOException $e) {
            // Code 23000 : une contrainte est violée, ici l'email UNIQUE.
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $erreurs[] = 'Cet email est déjà utilisé.';
        }
    }
}

$titre = 'Inscription | INEXORA IT';
require __DIR__ . '/includes/header.php';
?>
<h2>Inscription</h2>
<?php foreach ($erreurs as $erreur): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endforeach; ?>
<form method="post">
    <input type="hidden" name="csrf" value="<?= e(jeton_csrf()) ?>">
    <p><label>Nom <input name="nom" value="<?= e($nom) ?>" required></label></p>
    <p><label>Email <input type="email" name="email" value="<?= e($email) ?>" required></label></p>
    <p><label>Mot de passe <input type="password" name="mot_de_passe" minlength="8" required></label></p>
    <button>Créer mon compte</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>