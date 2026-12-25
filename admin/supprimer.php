<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
exiger_admin();

// Delete (suppression) : uniquement par POST, avec le jeton CSRF.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        // La fonction execute() : elle envoie l'id à la requête préparée.
        $pdo->prepare('DELETE FROM produits WHERE id = ?')->execute([$id]);
    }
}
header('Location: index.php');
exit;