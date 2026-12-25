<?php
// La fonction require_once : elle charge config.php une seule fois.
// __DIR__ : le dossier du fichier actuel.
require_once __DIR__ . '/config.php';

// Le bloc try / catch : il gère une erreur de connexion.
// PDO : l'outil de PHP qui communique avec une base de données.
// Exception : un objet qui signale une erreur.
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,      // signale les erreurs SQL
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // résultats en tableaux associatifs
            PDO::ATTR_EMULATE_PREPARES => false,              // vraies requêtes préparées
        ]
    );
} catch (PDOException $e) {
    // La fonction error_log() : elle écrit le détail dans le journal du serveur.
    error_log($e->getMessage());
    // La fonction exit() : elle arrête le script avec un message simple.
    exit('Erreur de connexion à la base de données.');
}