<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();

    // La fonction prepare() : elle prépare la recherche du compte par email.
    $requete = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = ?');
    $requete->execute([trim(champ('email'))]);
    $user = $requete->fetch();

    // La fonction password_verify() : elle compare le mot de passe à l'empreinte.
    if ($user && password_verify(champ('mot_de_passe'), $user['mot_de_passe'])) {
        // La fonction session_regenerate_id() : elle change l'identifiant de session.
        // Fixation de session : une attaque qui impose un identifiant connu.
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['role'] = $user['role'];
        header('Location: index.php');
        exit;
    }
    $erreur = 'Email ou mot de passe incorrect.';
}

$titre = 'Connexion | INEXORA IT';
require __DIR__ . '/includes/header.php';
?>
<h2>Connexion</h2>
<?php if (isset($_GET['inscrit'])): ?>
    <p>Compte créé, tu peux te connecter.</p>
<?php endif; ?>
<?php if ($erreur): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endif; ?>
<form method="post">
    <input type="hidden" name="csrf" value="<?= e(jeton_csrf()) ?>">
    <p><label>Email <input type="email" name="email" required></label></p>
    <p><label>Mot de passe <input type="password" name="mot_de_passe" required></label></p>
    <button>Se connecter</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>