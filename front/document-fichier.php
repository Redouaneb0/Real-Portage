<?php
// front/document-fichier.php — sert un document en aperçu ou en téléchargement, avec contrôle d'accès strict
require_once __DIR__ . '/../back/config/database.php';
require_once __DIR__ . '/../back/config/auth.php';

verifierCompteEnBase($pdo);
exigerConnexion();

$id = (int) ($_GET['id'] ?? 0);
$action = $_GET['action'] === 'download' ? 'download' : 'view'; // 'view' par défaut

if (!$id) {
    http_response_code(400);
    die('Requête invalide.');
}

$stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ?");
$stmt->execute([$id]);
$document = $stmt->fetch();

if (!$document) {
    http_response_code(404);
    die('Document introuvable.');
}

// ============================================
// CONTRÔLE D'ACCÈS : un formateur ne peut voir QUE ses propres documents.
// L'admin peut tout voir.
// ============================================
$estProprietaire = ($document['formateur_id'] === (int) $_SESSION['user_id']);
$estAdmin = ($_SESSION['role'] === 'admin');

if (!$estProprietaire && !$estAdmin) {
    http_response_code(403);
    die('Accès refusé.');
}

$cheminFichier = __DIR__ . '/../back/uploads/documents/' . $document['nom_fichier'];

if (!file_exists($cheminFichier)) {
    http_response_code(404);
    die('Fichier introuvable sur le serveur.');
}

// Détermination du type MIME (fallback générique si l'extension n'est pas reconnue)
$extension = strtolower(pathinfo($document['nom_fichier'], PATHINFO_EXTENSION));
$mimeTypes = [
    'pdf' => 'application/pdf',
    'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
    'doc' => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
];
$mime = $mimeTypes[$extension] ?? 'application/octet-stream';

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($cheminFichier));

$nomAffiche = str_replace('"', '', $document['nom_original']);
if ($action === 'download') {
    header('Content-Disposition: attachment; filename="' . $nomAffiche . '"');
} else {
    // Aperçu inline : uniquement pertinent pour PDF et images, sinon on force le téléchargement
    if (in_array($extension, ['pdf', 'jpg', 'jpeg', 'png'], true)) {
        header('Content-Disposition: inline; filename="' . $nomAffiche . '"');
    } else {
        header('Content-Disposition: attachment; filename="' . $nomAffiche . '"');
    }
}

readfile($cheminFichier);
exit;