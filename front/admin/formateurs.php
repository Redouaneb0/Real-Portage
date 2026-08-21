<?php
// front/admin/formateurs.php — CRUD complet en PHP classique
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

// Cette page est réservée aux administrateurs : un formateur ne peut ni ajouter,
// ni modifier, ni consulter la gestion des formateurs.
verifierCompteEnBase($pdo);
exigerAdmin();
exigerRole('admin');

$base = 'index.php?page=admin/formateurs';

$erreur = '';
$succes = '';

// ============================================
// SUPPRESSION
// ============================================
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    // On empêche un admin de se supprimer lui-même par erreur depuis cette page.
    if ($id !== (int) $_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: $base&success=deleted");
    exit;
}

// ============================================
// AJOUT ou MODIFICATION
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $specialites = trim($_POST['specialites'] ?? '');
    $role = trim($_POST['role'] ?? 'formateur');
    if (!in_array($role, ['formateur', 'admin'], true)) {
        $role = 'formateur';
    }

    if (empty($nom) || empty($prenom) || empty($email)) {
        $erreur = "Le nom, le prénom et l'email sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";
    } elseif ($id === 0 && empty($password)) {
        $erreur = "Un mot de passe est obligatoire pour un nouveau formateur.";
    } elseif ($id === 0 && strlen($password) < 8) {
        $erreur = "Le mot de passe doit contenir au moins 8 caractères.";
    } elseif ($id === (int) $_SESSION['user_id'] && $role !== 'admin') {
        $erreur = "Vous ne pouvez pas retirer votre propre rôle administrateur depuis cette page.";
    } else {
        if ($id > 0) {
            // Modification : on ne touche jamais au mot de passe ici
            $stmt = $pdo->prepare("UPDATE users SET email=?, role=? WHERE id=?");
            $stmt->execute([$email, $role, $id]);

            $stmt = $pdo->prepare(
                "UPDATE profils SET nom=?, prenom=?, telephone=?, specialites=? WHERE user_id=?"
            );
            $stmt->execute([$nom, $prenom, $telephone, $specialites, $id]);

            // Si l'admin modifie son propre compte, on synchronise sa session.
            if ($id === (int) $_SESSION['user_id']) {
                $_SESSION['role']  = $role;
                $_SESSION['email'] = $email;
            }

            header("Location: $base&success=updated");
            exit;
        } else {
            // Création : vérifier l'unicité de l'email
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $erreur = "Cet email est déjà utilisé.";
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);

                try {
                    $pdo->beginTransaction();

                    $stmt = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)");
                    $stmt->execute([$email, $hash, $role]);
                    $userId = $pdo->lastInsertId();

                    $stmt = $pdo->prepare(
                        "INSERT INTO profils (user_id, nom, prenom, telephone, specialites) VALUES (?, ?, ?, ?, ?)"
                    );
                    $stmt->execute([$userId, $nom, $prenom, $telephone, $specialites]);

                    $pdo->commit();
                    header("Location: $base&success=created");
                    exit;
                } catch (Exception $e) {
                    $pdo->rollBack();
                    $erreur = "Erreur lors de la création du formateur.";
                }
            }
        }
    }
}

// ============================================
// MESSAGES DE CONFIRMATION
// ============================================
if (isset($_GET['success'])) {
    $messages = [
        'created' => 'Formateur ajouté avec succès.',
        'updated' => 'Formateur modifié avec succès.',
        'deleted' => 'Formateur supprimé avec succès.',
    ];
    $succes = $messages[$_GET['success']] ?? '';
}

// ============================================
// SI ON MODIFIE : récupérer le compte à pré-remplir
// ============================================
$formateurEnEdition = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare(
        "SELECT u.id, u.email, u.role, p.nom, p.prenom, p.telephone, p.specialites
         FROM users u JOIN profils p ON p.user_id = u.id
         WHERE u.id = ?"
    );
    $stmt->execute([(int) $_GET['edit']]);
    $formateurEnEdition = $stmt->fetch();
}

// ============================================
// LISTE (formateurs ET admins, puisque le rôle peut être changé depuis cette page)
// ============================================
$stmt = $pdo->query(
    "SELECT u.id, u.email, u.role, p.nom, p.prenom, p.telephone, p.specialites
     FROM users u JOIN profils p ON p.user_id = u.id
     WHERE u.role IN ('formateur', 'admin')
     ORDER BY u.role ASC, p.nom ASC"
);
$formateurs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formateurs — Real Portage</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-stone-100 text-stone-900 font-['Inter'] p-6 lg:p-10">

    <div class="max-w-5xl mx-auto flex flex-col gap-6">

        <div class="flex items-center justify-between flex-wrap gap-3">
            <h1 class="font-['Fraunces'] text-2xl font-semibold text-emerald-950">Formateurs</h1>
            <a href="index.php?page=admin/dashboard" class="text-sm text-amber-600 hover:text-amber-700 font-medium">← Retour au tableau de bord</a>
        </div>

        <?php if ($succes): ?>
            <p class="bg-emerald-950/5 text-emerald-800 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($succes) ?></p>
        <?php endif; ?>
        <?php if ($erreur): ?>
            <p class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <!-- ============ FORMULAIRE ============ -->
        <div class="bg-white border border-black/10 rounded-2xl p-6">
            <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4">
                <?= $formateurEnEdition ? 'Modifier le formateur' : 'Ajouter un formateur' ?>
            </h2>

            <form method="POST" action="<?= $base ?>" class="grid sm:grid-cols-2 gap-4">
                <?php if ($formateurEnEdition): ?>
                    <input type="hidden" name="id" value="<?= $formateurEnEdition['id'] ?>">
                <?php endif; ?>

                <input type="text" name="nom" placeholder="Nom" required
                    value="<?= htmlspecialchars($formateurEnEdition['nom'] ?? '') ?>"
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <input type="text" name="prenom" placeholder="Prénom" required
                    value="<?= htmlspecialchars($formateurEnEdition['prenom'] ?? '') ?>"
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <input type="email" name="email" placeholder="Email" required
                    value="<?= htmlspecialchars($formateurEnEdition['email'] ?? '') ?>"
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <input type="tel" name="telephone" placeholder="Téléphone"
                    value="<?= htmlspecialchars($formateurEnEdition['telephone'] ?? '') ?>"
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <div>
                    <label class="block text-xs text-stone-500 mb-1">Rôle</label>
                    <select name="role"
                        class="w-full bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                        <option value="formateur" <?= (($formateurEnEdition['role'] ?? 'formateur') === 'formateur') ? 'selected' : '' ?>>Formateur</option>
                        <option value="admin" <?= (($formateurEnEdition['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Administrateur</option>
                    </select>
                </div>

                <?php if (!$formateurEnEdition): ?>
                    <input type="password" name="password" placeholder="Mot de passe (8 caractères min.)" required minlength="8"
                        class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                <?php endif; ?>

                <input type="text" name="specialites" placeholder="Spécialités (ex: Excel, PHP...)"
                    value="<?= htmlspecialchars($formateurEnEdition['specialites'] ?? '') ?>"
                    class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <?php if ($formateurEnEdition): ?>
                    <p class="sm:col-span-2 text-xs text-stone-400 -mt-2">Le mot de passe ne se modifie pas ici.</p>
                <?php endif; ?>

                <div class="sm:col-span-2 flex gap-3">
                    <button type="submit" class="bg-amber-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-amber-500">
                        <?= $formateurEnEdition ? 'Enregistrer les modifications' : 'Ajouter' ?>
                    </button>
                    <?php if ($formateurEnEdition): ?>
                        <a href="<?= $base ?>" class="text-sm text-stone-500 hover:text-emerald-950 px-4 py-2.5">Annuler</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- ============ LISTE ============ -->
        <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
            <?php if (empty($formateurs)): ?>
                <p class="text-center text-sm text-stone-400 py-10">Aucun formateur trouvé.</p>
            <?php else: ?>
                <div class="flex flex-col divide-y divide-black/5">
                    <?php foreach ($formateurs as $f): ?>
                        <div class="flex items-center justify-between gap-3 px-5 py-4 flex-wrap">
                            <div>
                                <div class="text-sm font-medium text-emerald-950 flex items-center gap-2">
                                    <?= htmlspecialchars($f['prenom'] . ' ' . $f['nom']) ?>
                                    <?php if ($f['role'] === 'admin'): ?>
                                        <span class="text-[10px] font-['IBM_Plex_Mono'] uppercase tracking-wide bg-emerald-950/10 text-emerald-800 px-2 py-0.5 rounded-full">Admin</span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-xs text-stone-400"><?= htmlspecialchars($f['email']) ?> · <?= htmlspecialchars($f['specialites'] ?: '—') ?></div>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="<?= $base ?>&edit=<?= $f['id'] ?>" class="text-sm text-amber-600 hover:text-amber-700 font-medium">Modifier</a>
                                <?php if ((int) $f['id'] !== (int) $_SESSION['user_id']): ?>
                                    <a href="<?= $base ?>&delete=<?= $f['id'] ?>"
                                       onclick="return confirm('Supprimer ce compte ?');"
                                       class="text-sm text-red-500 hover:text-red-700 font-medium">Supprimer</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</body>

</html>