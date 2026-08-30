<?php
// front/admin/profil.php — modification des informations du compte connecté
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';
require_once __DIR__ . '/../../back/config/validations.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('admin');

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
    verifierCsrf();

    $valeurs['nom']            = trim($_POST['nom'] ?? '');
    $valeurs['prenom']         = trim($_POST['prenom'] ?? '');
    $valeurs['date_naissance'] = trim($_POST['date_naissance'] ?? '');
    $valeurs['telephone']      = trim($_POST['telephone'] ?? '');
    $valeurs['specialites']    = trim($_POST['specialites'] ?? '');
    $valeurs['bio']            = trim($_POST['bio'] ?? '');
    $valeurs['email']          = trim($_POST['email'] ?? '');

    if ($valeurs['nom'] === '' || $valeurs['prenom'] === '') {
        $erreurs[] = "Le nom et le prénom sont obligatoires.";
    } else {
        if (!nomValide($valeurs['nom'])) {
            $erreurs[] = messageNomValide('Le nom');
        }
        if (!nomValide($valeurs['prenom'])) {
            $erreurs[] = messageNomValide('Le prénom');
        }
    }

    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Adresse email invalide.";
    }

    if ($valeurs['telephone'] !== '' && !telephoneValide($valeurs['telephone'])) {
        $erreurs[] = "Le numéro de téléphone n'est pas valide (format attendu : 06 12 34 56 78).";
    }

    if ($valeurs['date_naissance'] !== '') {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $valeurs['date_naissance'])) {
            $erreurs[] = "La date de naissance n'est pas valide.";
        } else {
            $anneeNaissance = (int) substr($valeurs['date_naissance'], 0, 4);
            $anneeActuelle = (int) date('Y');
            if ($anneeNaissance < 1900 || $anneeNaissance > $anneeActuelle) {
                $erreurs[] = "La date de naissance n'est pas plausible.";
            }
        }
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
        $telephoneNormalise = $valeurs['telephone'] !== '' ? normaliserTelephone($valeurs['telephone']) : '';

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
            $telephoneNormalise,
            $valeurs['specialites'],
            $valeurs['bio'],
            $userId,
        ]);
        $pdo->commit();

        $_SESSION['email'] = $valeurs['email'];
        $valeurs['telephone'] = $telephoneNormalise;
        $succes = "Vos informations ont été mises à jour.";
    }
}

// ============================================
// CHANGEMENT DE MOT DE PASSE
// ============================================
$erreursMdp = [];
$succesMdp  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'password') {
    verifierCsrf();

    $mdpActuel  = $_POST['mdp_actuel'] ?? '';
    $mdpNouveau = $_POST['mdp_nouveau'] ?? '';
    $mdpConfirm = $_POST['mdp_confirm'] ?? '';

    $stmt = $pdo->prepare('SELECT password FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $hashActuel = $stmt->fetchColumn();

    if (!password_verify($mdpActuel, $hashActuel)) {
        $erreursMdp[] = "Le mot de passe actuel est incorrect.";
    }
    if (!motDePasseRobuste($mdpNouveau)) {
        $erreursMdp[] = messageMotDePasseRobuste();
    }
    if ($mdpNouveau !== $mdpConfirm) {
        $erreursMdp[] = "Les nouveaux mots de passe ne correspondent pas.";
    }

    if (empty($erreursMdp)) {
        $nouveauHash = password_hash($mdpNouveau, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->execute([$nouveauHash, $userId]);
        // Un changement de mot de passe justifie une nouvelle session propre
        session_regenerate_id(true);
        $succesMdp = "Votre mot de passe a été modifié.";
    }
}

$nomAffiche = trim($valeurs['prenom'] . ' ' . $valeurs['nom']);
if ($nomAffiche === '') {
    $nomAffiche = $valeurs['email'];
}

$pageActive = '';
$pageEyebrow = 'Gestion';
$pageTitle = 'Mon profil';
require __DIR__ . '/includes/header.php';
?>

<!-- ============ EN-TÊTE PROFIL ============ -->
<div class="bg-white border border-black/10 rounded-2xl p-6 flex items-center gap-4">
    <div class="w-14 h-14 rounded-full bg-amber-600 flex items-center justify-center font-['Fraunces'] text-xl font-semibold text-white shrink-0">
        <?= htmlspecialchars(mb_strtoupper(mb_substr($nomAffiche, 0, 1))) ?>
    </div>
    <div class="min-w-0">
        <div class="font-['Fraunces'] text-lg font-semibold text-emerald-950 truncate"><?= htmlspecialchars($nomAffiche) ?></div>
        <div class="text-sm text-stone-500 truncate"><?= htmlspecialchars($valeurs['email']) ?></div>
        <span class="inline-block mt-1 text-[11px] font-['IBM_Plex_Mono'] uppercase tracking-wide bg-emerald-950/10 text-emerald-800 px-2 py-0.5 rounded-full">
            <?= htmlspecialchars($profil['role'] === 'admin' ? 'Administrateur' : 'Formateur') ?>
        </span>
    </div>
</div>

<!-- ============ INFORMATIONS PERSONNELLES ============ -->
<div class="bg-white border border-black/10 rounded-2xl p-6">
    <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4">Informations personnelles</h2>

    <?php if ($succes): ?><p class="bg-emerald-950/5 text-emerald-800 text-sm px-4 py-3 rounded-xl mb-4"><?= htmlspecialchars($succes) ?></p><?php endif; ?>
    <?php if (!empty($erreurs)): ?>
        <div class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-xl mb-4">
            <ul class="list-disc list-inside space-y-0.5">
                <?php foreach ($erreurs as $erreur): ?><li><?= htmlspecialchars($erreur) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= $base ?>" class="grid sm:grid-cols-2 gap-4">
        <?= champCsrf() ?>
        <input type="hidden" name="action" value="infos">

        <input type="text" name="prenom" placeholder="Prénom" required
            pattern="[A-Za-zÀ-ÖØ-öø-ÿ' -]{2,}" title="Lettres uniquement, 2 caractères minimum"
            value="<?= htmlspecialchars($valeurs['prenom']) ?>"
            class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

        <input type="text" name="nom" placeholder="Nom" required
            pattern="[A-Za-zÀ-ÖØ-öø-ÿ' -]{2,}" title="Lettres uniquement, 2 caractères minimum"
            value="<?= htmlspecialchars($valeurs['nom']) ?>"
            class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

        <input type="email" name="email" placeholder="Email" required
            value="<?= htmlspecialchars($valeurs['email']) ?>"
            class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

        <input type="tel" name="telephone" placeholder="06 12 34 56 78"
            pattern="^(?:(?:\+33|0)\s?[1-9](?:[\s.-]?\d{2}){4})$" title="Format attendu : 06 12 34 56 78"
            value="<?= htmlspecialchars($valeurs['telephone']) ?>"
            class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

        <div>
            <label class="block text-xs text-stone-500 mb-1">Date de naissance</label>
            <input type="date" name="date_naissance"
                value="<?= htmlspecialchars($valeurs['date_naissance']) ?>"
                class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        </div>

        <input type="text" name="specialites" placeholder="Spécialités (ex: Excel, PHP...)"
            value="<?= htmlspecialchars($valeurs['specialites']) ?>"
            class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

        <textarea name="bio" placeholder="Courte présentation..." rows="3"
            class="sm:col-span-2 w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600"><?= htmlspecialchars($valeurs['bio']) ?></textarea>

        <div class="sm:col-span-2">
            <button type="submit" class="bg-amber-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-amber-500">Enregistrer les modifications</button>
        </div>
    </form>
</div>

<!-- ============ MOT DE PASSE ============ -->
<div class="bg-white border border-black/10 rounded-2xl p-6">
    <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4">Modifier le mot de passe</h2>

    <?php if ($succesMdp): ?><p class="bg-emerald-950/5 text-emerald-800 text-sm px-4 py-3 rounded-xl mb-4"><?= htmlspecialchars($succesMdp) ?></p><?php endif; ?>
    <?php if (!empty($erreursMdp)): ?>
        <div class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-xl mb-4">
            <ul class="list-disc list-inside space-y-0.5">
                <?php foreach ($erreursMdp as $erreur): ?><li><?= htmlspecialchars($erreur) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= $base ?>" class="grid sm:grid-cols-3 gap-4">
        <?= champCsrf() ?>
        <input type="hidden" name="action" value="password">

        <input type="password" name="mdp_actuel" placeholder="Mot de passe actuel" required
            class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

        <input type="password" name="mdp_nouveau" placeholder="Nouveau mot de passe" required minlength="8"
            pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$" title="8 caractères min., avec majuscule, minuscule et chiffre"
            class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

        <input type="password" name="mdp_confirm" placeholder="Confirmer le nouveau mot de passe" required minlength="8"
            class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

        <p class="sm:col-span-3 text-xs text-stone-400 -mt-2">8 caractères min., avec majuscule, minuscule et chiffre.</p>

        <div class="sm:col-span-3">
            <button type="submit" class="bg-emerald-950 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-emerald-900">Changer le mot de passe</button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>