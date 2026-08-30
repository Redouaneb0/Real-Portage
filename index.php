<?php
// ============ ROUTEUR ============
// index.php?page=contact charge front/contact.php
// index.php?page=admin/apprenants charge front/admin/apprenants.php
// Toutes les pages visibles (vues) vivent dans le dossier front/.
// La logique d'aiguillage, elle, vit ici, à la racine.

$pagesAutorisees = [
    'home',
    'contact',
    'login',
    'register',
    'logout',
    'password',
    'reset-password',
    'admin/dashboard',
    'admin/apprenants',
    'admin/formateurs',
    'admin/modules',
    'admin/creneaux',
    'admin/profil',
    'admin/formations',
    'admin/documents',
    'admin/ressources',
    'admin/planning',
    'formateur/dashboard',
    'formateur/profil',
    'formateur/planning',
    'formateur/ressources',
    'formateur/documents',
    'document-fichier',       // — sert les fichiers de manière sécurisée
    'mentions-legales',
    'conditions-generales',
    'politique-confidentialite',
];

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$currentPage = $page;


if (!in_array($page, $pagesAutorisees, true)) {
    $page = 'home';
}

$fichier = __DIR__ . '/front/' . $page . '.php';

if (file_exists($fichier)) {
    require $fichier;
} else {
    require __DIR__ . '/front/home.php';
}
