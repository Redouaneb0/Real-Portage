<?php
// front/admin/profil.php — modification des informations du compte connecté
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

// On vérifie d'abord que le compte existe toujours en base (déconnexion auto sinon),
// puis on exige la connexion.
verifierCompteEnBase($pdo);
exigerConnexion();

$userId = $_SESSION['user_id'];
$base   = 'index.php?page=admin/profil';

$erreurs = [];
$succes  = '';

// ============================================
// RÉCUPÉRATION DES INFOS ACTUELLES
// ============================================
$stmt = $pdo->prepare(
    'SELECT u.email, u.role, p.nom, p.prenom, p.date_naissance, p.telephone, p.specialites, p.bio
     FROM users u
     LEFT JOIN profils p ON p.user_id = u.id
     WHERE u.id = ?'
);
$stmt->execute([$userId]);
$profil = $stmt->fetch();

if (!$profil) {
    redirigerVers('logout');
}

// Valeurs par défaut pour le formulaire (écrasées par le POST en cas d'erreur de validation)
$valeurs = [
    'nom'            => $profil['nom'] ?? '',
    'prenom'         => $profil['prenom'] ?? '',
    'date_naissance' => $profil['date_naissance'] ?? '',
    'telephone'      => $profil['telephone'] ?? '',
    'specialites'    => $profil['specialites'] ?? '',
    'bio'            => $profil['bio'] ?? '',
    'email'          => $profil['email'],
];

// ============================================
// MISE À JOUR DES INFORMATIONS
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'infos') {
    $valeurs['nom']            = trim($_POST['nom'] ?? '');
    $valeurs['prenom']         = trim($_POST['prenom'] ?? '');
    $valeurs['date_naissance'] = trim($_POST['date_naissance'] ?? '');
    $valeurs['telephone']      = trim($_POST['telephone'] ?? '');
    $valeurs['specialites']    = trim($_POST['specialites'] ?? '');
    $valeurs['bio']            = trim($_POST['bio'] ?? '');
    $valeurs['email']          = trim($_POST['email'] ?? '');

    if ($valeurs['nom'] === '' || $valeurs['prenom'] === '') {
        $erreurs[] = "Le nom et le prénom sont obligatoires.";
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Adresse email invalide.";
    }

    // Email déjà pris par un autre compte ?
    if (empty($erreurs)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $stmt->execute([$valeurs['email'], $userId]);
        if ($stmt->fetch()) {
            $erreurs[] = "Cette adresse email est déjà utilisée par un autre compte.";
        }
    }

    if (empty($erreurs)) {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('UPDATE users SET email = ? WHERE id = ?');
        $stmt->execute([$valeurs['email'], $userId]);

        $stmt = $pdo->prepare(
            'UPDATE profils SET nom = ?, prenom = ?, date_naissance = ?, telephone = ?, specialites = ?, bio = ?
             WHERE user_id = ?'
        );
        $stmt->execute([
            $valeurs['nom'],
            $valeurs['prenom'],
            $valeurs['date_naissance'] !== '' ? $valeurs['date_naissance'] : null,
            $valeurs['telephone'],
            $valeurs['specialites'],
            $valeurs['bio'],
            $userId,
        ]);

        $pdo->commit();

        $_SESSION['email'] = $valeurs['email'];
        $succes = "Vos informations ont été mises à jour.";
    }
}

// ============================================
// CHANGEMENT DE MOT DE PASSE
// ============================================
$erreursMdp = [];
$succesMdp  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'password') {
    $mdpActuel = $_POST['mdp_actuel'] ?? '';
    $mdpNouveau = $_POST['mdp_nouveau'] ?? '';
    $mdpConfirm = $_POST['mdp_confirm'] ?? '';

    $stmt = $pdo->prepare('SELECT password FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $hashActuel = $stmt->fetchColumn();

    if (!password_verify($mdpActuel, $hashActuel)) {
        $erreursMdp[] = "Le mot de passe actuel est incorrect.";
    }
    if (strlen($mdpNouveau) < 8) {
        $erreursMdp[] = "Le nouveau mot de passe doit contenir au moins 8 caractères.";
    }
    if ($mdpNouveau !== $mdpConfirm) {
        $erreursMdp[] = "Les nouveaux mots de passe ne correspondent pas.";
    }

    if (empty($erreursMdp)) {
        $nouveauHash = password_hash($mdpNouveau, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->execute([$nouveauHash, $userId]);
        $succesMdp = "Votre mot de passe a été modifié.";
    }
}

$nomAffiche = trim($valeurs['prenom'] . ' ' . $valeurs['nom']);
if ($nomAffiche === '') {
    $nomAffiche = $valeurs['email'];
}
$initiale = mb_strtoupper(mb_substr($nomAffiche, 0, 1));
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil — Real Portage</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="asset/css/profil.css">
</head>

<body>

    <div class="profil-wrap">

        <div class="profil-topbar">
            <h1 class="profil-title">Mon profil</h1>
            <a href="index.php?page=admin/dashboard" class="back-link">← Retour au tableau de bord</a>
        </div>

        <!-- ============ EN-TÊTE PROFIL ============ -->
        <div class="profil-header">
            <div class="profil-avatar">
                <?= htmlspecialchars($initiale) ?>
            </div>
            <div>
                <div class="profil-header-name"><?= htmlspecialchars($nomAffiche) ?></div>
                <div class="profil-header-email"><?= htmlspecialchars($valeurs['email']) ?></div>
                <div class="profil-header-role">
                    <?= htmlspecialchars($profil['role'] === 'admin' ? 'Administrateur' : 'Formateur') ?>
                </div>
            </div>
        </div>

        <!-- ============ INFORMATIONS PERSONNELLES ============ -->
        <div class="card">
            <h2 class="card-title">Informations personnelles</h2>

            <?php if ($succes): ?>
                <p class="msg msg-success"><?= htmlspecialchars($succes) ?></p>
            <?php endif; ?>
            <?php if (!empty($erreurs)): ?>
                <div class="msg msg-error">
                    <ul>
                        <?php foreach ($erreurs as $erreur): ?>
                            <li><?= htmlspecialchars($erreur) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= $base ?>" class="form-grid form-grid-2">
                <input type="hidden" name="action" value="infos">

                <input type="text" name="prenom" placeholder="Prénom" required
                    value="<?= htmlspecialchars($valeurs['prenom']) ?>">

                <input type="text" name="nom" placeholder="Nom" required
                    value="<?= htmlspecialchars($valeurs['nom']) ?>">

                <input type="email" name="email" placeholder="Email" required
                    value="<?= htmlspecialchars($valeurs['email']) ?>">

                <input type="tel" name="telephone" placeholder="Téléphone"
                    value="<?= htmlspecialchars($valeurs['telephone']) ?>">

                <div>
                    <label class="field-label">Date de naissance</label>
                    <input type="date" name="date_naissance"
                        value="<?= htmlspecialchars($valeurs['date_naissance']) ?>">
                </div>

                <input type="text" name="specialites" placeholder="Spécialités (ex: Excel, PHP...)"
                    value="<?= htmlspecialchars($valeurs['specialites']) ?>">

                <textarea name="bio" placeholder="Courte présentation..." class="col-span-2"><?= htmlspecialchars($valeurs['bio']) ?></textarea>

                <div class="col-span-2">
                    <button type="submit" class="btn btn-amber">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>

        <!-- ============ MOT DE PASSE ============ -->
        <div class="card">
            <h2 class="card-title">Modifier le mot de passe</h2>

            <?php if ($succesMdp): ?>
                <p class="msg msg-success"><?= htmlspecialchars($succesMdp) ?></p>
            <?php endif; ?>
            <?php if (!empty($erreursMdp)): ?>
                <div class="msg msg-error">
                    <ul>
                        <?php foreach ($erreursMdp as $erreur): ?>
                            <li><?= htmlspecialchars($erreur) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= $base ?>" class="form-grid form-grid-3">
                <input type="hidden" name="action" value="password">

                <input type="password" name="mdp_actuel" placeholder="Mot de passe actuel" required>

                <input type="password" name="mdp_nouveau" placeholder="Nouveau mot de passe" required minlength="8">

                <input type="password" name="mdp_confirm" placeholder="Confirmer le nouveau mot de passe" required minlength="8">

                <div class="col-span-3">
                    <button type="submit" class="btn btn-emerald">
                        Changer le mot de passe
                    </button>
                </div>
            </form>
        </div>

    </div>
</body>

</html>