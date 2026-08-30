<?php
// back/config/upload.php

/**
 * Traite un fichier uploadé de façon sécurisée :
 * - vérifie l'extension contre une liste blanche
 * - vérifie le CONTENU RÉEL du fichier (pas juste son nom/extension)
 * - vérifie la taille maximale
 * - génère un nom de fichier ALÉATOIRE
 *
 * @param array $fichier       Un élément de $_FILES
 * @param array $extensionsOk  Extensions autorisées, ex: ['pdf', 'jpg', 'png']
 * @param int   $tailleMaxMo   Taille max en Mo
 * @param string $dossierCible Dossier de destination
 *
 * @return array ['success' => bool, 'nom_fichier' => string, 'nom_original' => string, 'erreur' => string]
 */
function traiterUpload(array $fichier, array $extensionsOk, int $tailleMaxMo, string $dossierCible): array
{
    if (!isset($fichier['error']) || $fichier['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => false, 'erreur' => "Aucun fichier sélectionné."];
    }
    if ($fichier['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'erreur' => "Erreur lors de l'envoi du fichier."];
    }

    $tailleMaxOctets = $tailleMaxMo * 1024 * 1024;
    if ($fichier['size'] > $tailleMaxOctets) {
        return ['success' => false, 'erreur' => "Le fichier dépasse la taille maximale autorisée ({$tailleMaxMo} Mo)."];
    }

    $nomOriginal = $fichier['name'];
    $extension = strtolower(pathinfo($nomOriginal, PATHINFO_EXTENSION));

    if (!in_array($extension, $extensionsOk, true)) {
        return ['success' => false, 'erreur' => "Type de fichier non autorisé (autorisés : " . implode(', ', $extensionsOk) . ")."];
    }

    // ============================================
    // VÉRIFICATION DU CONTENU RÉEL DU FICHIER
    // Une extension .pdf ne suffit pas à prouver que le fichier EST un PDF —
    // n'importe qui peut renommer un fichier. On vérifie le contenu binaire réel.
    // ============================================
    $mimesAutorisesParExtension = [
        'pdf'  => ['application/pdf'],
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png'  => ['image/png'],
        'doc'  => ['application/msword', 'application/x-ole-storage', 'application/octet-stream'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
        'ppt'  => ['application/vnd.ms-powerpoint', 'application/x-ole-storage', 'application/octet-stream'],
        'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip'],
    ];

    if (isset($mimesAutorisesParExtension[$extension])) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeReel = finfo_file($finfo, $fichier['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeReel, $mimesAutorisesParExtension[$extension], true)) {
            return ['success' => false, 'erreur' => "Le contenu du fichier ne correspond pas à l'extension .{$extension}. Fichier rejeté."];
        }
    }

    // Vérification supplémentaire pour les images : le fichier doit être une image
    // réellement décodable, pas juste porter la bonne extension/MIME.
    if (in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
        if (@getimagesize($fichier['tmp_name']) === false) {
            return ['success' => false, 'erreur' => "Le fichier image est corrompu ou invalide."];
        }
    }

    // Nom de fichier totalement aléatoire : impossible à deviner, jamais de collision
    $nomFichier = bin2hex(random_bytes(16)) . '.' . $extension;
    $cheminComplet = rtrim($dossierCible, '/') . '/' . $nomFichier;

    if (!move_uploaded_file($fichier['tmp_name'], $cheminComplet)) {
        return ['success' => false, 'erreur' => "Impossible d'enregistrer le fichier sur le serveur."];
    }

    return [
        'success' => true,
        'nom_fichier' => $nomFichier,
        'nom_original' => $nomOriginal,
        'erreur' => '',
    ];
}
