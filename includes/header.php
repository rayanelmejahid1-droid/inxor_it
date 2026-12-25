<?php
// La fonction require_once : elle charge un fichier une seule fois.
require_once __DIR__ . '/fonctions.php';
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php // La fonction e() : elle affiche un texte sans risque XSS. ?>
    <title><?= e($titre ?? 'INEXORA IT') ?></title>
    <link rel="stylesheet" href="/inexora/css/style.css">
</head>
<body>
<header>
    <h1>INEXORA IT</h1>
    <p>Votre boutique de solutions IT</p>
    <nav>
        <a href="/inexora/index.php">Accueil</a>
        <a href="/inexora/catalogue.php">Catalogue</a>
        <?php
        // La fonction isset() : elle vérifie si le visiteur est connecté.
        if (isset($_SESSION['user_id'])): ?>
            <span>Bonjour <?= e($_SESSION['nom']) ?></span>
            <form method="post" action="/inexora/deconnexion.php" class="inline">
                <input type="hidden" name="csrf" value="<?= e(jeton_csrf()) ?>">
                <button>Déconnexion</button>
            </form>
        <?php else: ?>
            <a href="/inexora/inscription.php">Inscription</a>
            <a href="/inexora/connexion.php">Connexion</a>
        <?php endif; ?>
    </nav>
</header>
<main>