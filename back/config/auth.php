<?php
// ============================================
// Fonctions utilitaires pour l'authentification
// ============================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Redirige vers une page du routeur et arrête le script. */
function redirigerVers(string $page, array $params = []): void {
    $query = array_merge(['page' => $page], $params);
    header('Location: ?' . http_build_query($query));
    exit;
}

/** L'utilisateur est-il connecté ? */
function estConnecte(): bool {
    return !empty($_SESSION['user_id']);
}

/** Exige une connexion, sinon redirige vers login. */
function exigerConnexion(): void {
    if (!estConnecte()) {
        redirigerVers('login');
    }
}
