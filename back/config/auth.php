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

/** L'utilisateur connecté a-t-il le rôle admin ? */
function estAdmin(): bool {
    return estConnecte() && ($_SESSION['role'] ?? '') === 'admin';
}

/** Exige une connexion, sinon redirige vers login. */
function exigerConnexion(): void {
    if (!estConnecte()) {
        redirigerVers('login');
    }
}

/** Exige le rôle admin, sinon redirige vers le tableau de bord. */
function exigerAdmin(): void {
    exigerConnexion();
    if (!estAdmin()) {
        redirigerVers('admin/dashboard', ['erreur' => 'acces_refuse']);
    }
}

/**
 * Bloque l'accès si l'utilisateur connecté n'a pas le rôle requis.
 * À utiliser APRÈS exigerConnexion() (qui vérifie déjà qu'on est connecté).
 */
function exigerRole(string $roleRequis): void
{
    if (($_SESSION['role'] ?? null) !== $roleRequis) {
        redirigerVers('home');
    }
}

/**
 * Vérifie que le compte en session existe toujours en base et est actif.
 * Utile si le compte a été supprimé ou désactivé pendant que la session était ouverte
 * (la session seule ne suffit pas à garantir que le compte est toujours valide).
 * Si le compte n'est plus valide, la session est détruite.
 */
function verifierCompteEnBase(PDO $pdo): void {
    if (!estConnecte()) {
        return;
    }

    $stmt = $pdo->prepare('SELECT id, is_active FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user || !$user['is_active']) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
}