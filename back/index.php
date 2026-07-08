<?php
// ============ ROUTEUR ============
// back/index.php?page=contact charge front/contact.php, etc.
// Toutes les pages visibles (vues) vivent dans le dossier front/.
// La logique d'aiguillage, elle, vit ici, dans back/.

// Liste blanche des pages autorisées (sécurité : on évite tout accès libre au système de fichiers)
$pagesAutorisees = ['home', 'contact', 'login', 'register', 'logout', 'password', 'reset-password'];

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

if (!in_array($page, $pagesAutorisees, true)) {
    $page = 'home';
}

// front/ est au même niveau que back/, donc on remonte d'un dossier
$fichier = __DIR__ . '/../front/' . $page . '.php';

if (file_exists($fichier)) {
    require $fichier;
} else {
    require __DIR__ . '/../front/home.php';
}