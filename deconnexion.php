<?php
// La fonction require_once : elle charge la session avant la page.
require_once __DIR__ . '/includes/auth.php';

$titre = 'Accueil | INEXORA IT';
require __DIR__ . '/includes/header.php';
?>
<h2>Bienvenue chez INEXORA IT</h2>
<p>Matériel réseau, téléphonie IP, vidéosurveillance et câblage.</p>
<p><a href="catalogue.php">Voir le catalogue</a></p>
<?php
// La fonction isset() : ici, elle évite une erreur pour un visiteur sans rôle.
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <p><a href="admin/index.php">Administration des produits</a></p>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>