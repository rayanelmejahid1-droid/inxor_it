<?php
// La fonction session_start() : elle démarre la session.
// Session : une mémoire côté serveur qui suit le visiteur.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// La fonction jeton_csrf() : elle crée un code secret pour les formulaires.
// CSRF : une attaque qui envoie un formulaire à ta place.
function jeton_csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// La fonction verifier_csrf() : elle refuse un formulaire sans le bon code.
function verifier_csrf(): void
{
    $recu = $_POST['csrf'] ?? '';
    if (!is_string($recu) || !hash_equals(jeton_csrf(), $recu)) {
        http_response_code(403);
        exit('Formulaire expiré ou invalide.');
    }
}

// La fonction champ() : elle lit un champ POST sous forme de texte.
function champ(string $nom): string
{
    $valeur = $_POST[$nom] ?? '';
    return is_string($valeur) ? $valeur : '';
}

// La fonction exiger_admin() : elle protège les pages d'administration.
// Authentification : savoir qui tu es. Autorisation : savoir ce que tu as le droit de faire.
function exiger_admin(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: /inexora/connexion.php');
        exit;
    }
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        exit('Accès refusé.');
    }
}