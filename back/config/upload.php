<?php
// back/config/upload.php

/**
 * Traite un fichier uploadé de façon sécurisée :
 * - vérifie l'extension contre une liste blanche
 * - vérifie la taille maximale
 * - génère un nom de fichier ALÉATOIRE (jamais le nom d'origine) pour éviter
 *   les collisions et empêcher de deviner l'emplacement d'un fichier
 *
 * @param array $fichier       Un élément de $_FILES (ex: $_FILES['document'])
 * @param array $extensionsOk  Extensions autorisées, ex: ['pdf', 'jpg', 'png']
 * @param int   $tailleMaxMo   Taille max en Mo
 * @param string $dossierCible Dossier de destination (doit exister et être accessible en écriture)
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