<?php
// front/document-fichier.php — sert un fichier en aperçu ou en téléchargement, avec contrôle d'accès strict
require_once __DIR__ . '/../back/config/database.php';
require_once __DIR__ . '/../back/config/auth.php';

verifierCompteEnBase($pdo);
exigerConnexion();

$id = (int) ($_GET['id'] ?? 0);
$type = $_GET['type'] === 'ressource' ? 'ressource' : 'document'; // 'document' par défaut
$action = $_GET['action'] === 'download' ? 'download' : 'view';

if (!$id) {
    http_response_code(400);
    die('Requête invalide.');
}

if ($type === 'document') {
    // ============================================
    // DOCUMENT PERSONNEL (bulletin de paie, ordonnance...)
    // Accès : uniquement le formateur concerné, ou l'admin
    // ============================================
    $stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ?");
    $stmt->execute([$id]);
    $fichierInfo = $stmt->fetch();

    if (!$fichierInfo) {
        http_response_code(404);
        die('Document introuvable.');
    }

    $estProprietaire = ($fichierInfo['formateur_id'] === (int) $_SESSION['user_id']);
    $estAdmin = ($_SESSION['role'] === 'admin');

    if (!$estProprietaire && !$estAdmin) {
        http_response_code(403);
        die('Accès refusé.');
    }

    $cheminFichier = __DIR__ . '/../back/uploads/documents/' . $fichierInfo['nom_fichier'];
} else {
    // ============================================
    // RESSOURCE PÉDAGOGIQUE (support de cours)
    // Accès : l'admin, ou un formateur qui enseigne la formation liée à ce module
    // ============================================
    $stmt = $pdo->prepare(
        "SELECT r.*, m.formation_id
         FROM ressources_pedagogiques r
         JOIN modules m ON m.id = r.module_id
         WHERE r.id = ?"
    );
    $stmt->execute([$id]);
    $fichierInfo = $stmt->fetch();

    if (!$fichierInfo) {
        http_response_code(404);
        die('Ressource introuvable.');
    }

    $estAdmin = ($_SESSION['role'] === 'admin');
    $enseigneCetteFormation = false;

    if (!$estAdmin) {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM creneaux WHERE formateur_id = ? AND formation_id = ?"
        );
        $stmt->execute([$_SESSION['user_id'], $fichierInfo['formation_id']]);
        $enseigneCetteFormation = ((int) $stmt->fetchColumn()) > 0;
    }

    if (!$estAdmin && !$enseigneCetteFormation) {
        http_response_code(403);
        die('Accès refusé.');
    }

    $cheminFichier = __DIR__ . '/../back/uploads/ressources/' . $fichierInfo['nom_fichier'];
}

if (!file_exists($cheminFichier)) {
    http_response_code(404);
    die('Fichier introuvable sur le serveur.');
}

// ============================================
// ENVOI DU FICHIER
// ============================================
$extension = strtolower(pathinfo($fichierInfo['nom_fichier'], PATHINFO_EXTENSION));
$mimeTypes = [
    'pdf' => 'application/pdf',
    'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
    'doc' => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'ppt' => 'application/vnd.ms-powerpoint',
    'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
];
$mime = $mimeTypes[$extension] ?? 'application/octet-stream';

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($cheminFichier));

$nomAffiche = str_replace('"', '', $fichierInfo['nom_original']);
if ($action === 'download') {
    header('Content-Disposition: attachment; filename="' . $nomAffiche . '"');
} else {
    if (in_array($extension, ['pdf', 'jpg', 'jpeg', 'png'], true)) {
        header('Content-Disposition: inline; filename="' . $nomAffiche . '"');
    } else {
        header('Content-Disposition: attachment; filename="' . $nomAffiche . '"');
    }
}

readfile($cheminFichier);
exit;
