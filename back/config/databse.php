<?php
// ============================================
// Connexion à la base de données (PDO)
// Configuration WAMP : utilisateur root, sans mot de passe
// ============================================

$dbHost = 'localhost';
$dbName = 'bdd_real_conseil';
$dbUser = 'root';
$dbPass = '';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // En production, ne jamais afficher le message d'erreur brut à l'utilisateur.
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}