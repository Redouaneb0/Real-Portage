<?php
// front/admin/formateurs.php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';
require_once __DIR__ . '/../../back/config/validations.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('admin');

$base = 'index.php?page=admin/formateurs';
$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    verifierCsrf();
    $id = (int) $_POST['delete_id'];
    if ($id !== (int) $_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: $base&success=deleted");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nom'])) {
    verifierCsrf();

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
    } elseif (!nomValide($nom)) {
        $erreur = messageNomValide('Le nom');
    } elseif (!nomValide($prenom)) {
        $erreur = messageNomValide('Le prénom');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";
    } elseif ($telephone !== '' && !telephoneValide($telephone)) {
        $erreur = "Le numéro de téléphone n'est pas valide (format attendu : 06 12 34 56 78).";
    } elseif ($id === 0 && empty($password)) {
        $erreur = "Un mot de passe est obligatoire pour un nouveau formateur.";
    } elseif ($id === 0 && !motDePasseRobuste($password)) {
        $erreur = messageMotDePasseRobuste();
    } elseif ($id === (int) $_SESSION['user_id'] && $role !== 'admin') {
        $erreur = "Vous ne pouvez pas retirer votre propre rôle administrateur depuis cette page.";
    } else {
        if ($telephone !== '') {
            $telephone = normaliserTelephone($telephone);
        }

        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE users SET email=?, role=? WHERE id=?");
            $stmt->execute([$email, $role, $id]);
            $stmt = $pdo->prepare("UPDATE profils SET nom=?, prenom=?, telephone=?, specialites=? WHERE user_id=?");
            $stmt->execute([$nom, $prenom, $telephone, $specialites, $id]);
            if ($id === (int) $_SESSION['user_id']) {
                $_SESSION['role'] = $role;
                $_SESSION['email'] = $email;
            }
            header("Location: $base&success=updated");
            exit;
        } else {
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
                    $stmt = $pdo->prepare("INSERT INTO profils (user_id, nom, prenom, telephone, specialites) VALUES (?, ?, ?, ?, ?)");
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

if (isset($_GET['success'])) {
    $messages = ['created' => 'Formateur ajouté avec succès.', 'updated' => 'Formateur modifié avec succès.', 'deleted' => 'Formateur supprimé avec succès.'];
    $succes = $messages[$_GET['success']] ?? '';
}

$formateurEnEdition = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT u.id, u.email, u.role, p.nom, p.prenom, p.telephone, p.specialites FROM users u JOIN profils p ON p.user_id = u.id WHERE u.id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $formateurEnEdition = $stmt->fetch();
}

$stmt = $pdo->query("SELECT u.id, u.email, u.role, p.nom, p.prenom, p.telephone, p.specialites FROM users u JOIN profils p ON p.user_id = u.id WHERE u.role IN ('formateur', 'admin') ORDER BY u.role ASC, p.nom ASC");
$formateurs = $stmt->fetchAll();

$pageActive = 'admin/formateurs';
$pageEyebrow = 'Gestion';
$pageTitle = 'Formateurs';
require __DIR__ . '/includes/header.php';
?>

<?php if ($succes): ?><p class="bg-emerald-950/5 text-emerald-800 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($succes) ?></p><?php endif; ?>
<?php if ($erreur): ?><p class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>

<div class="bg-white border border-black/10 rounded-2xl p-6">
    <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4"><?= $formateurEnEdition ? 'Modifier le formateur' : 'Ajouter un formateur' ?></h2>
    <form method="POST" action="<?= $base ?>" class="grid sm:grid-cols-2 gap-4">
        <?= champCsrf() ?>
        <?php if ($formateurEnEdition): ?><input type="hidden" name="id" value="<?= $formateurEnEdition['id'] ?>"><?php endif; ?>
        <input type="text" name="nom" placeholder="Nom" required
            pattern="[A-Za-zÀ-ÖØ-öø-ÿ' -]{2,}" title="Lettres uniquement, 2 caractères minimum"
            value="<?= htmlspecialchars($formateurEnEdition['nom'] ?? '') ?>" class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <input type="text" name="prenom" placeholder="Prénom" required
            pattern="[A-Za-zÀ-ÖØ-öø-ÿ' -]{2,}" title="Lettres uniquement, 2 caractères minimum"
            value="<?= htmlspecialchars($formateurEnEdition['prenom'] ?? '') ?>" class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <input type="email" name="email" placeholder="Email" required value="<?= htmlspecialchars($formateurEnEdition['email'] ?? '') ?>" class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <input type="tel" name="telephone" placeholder="06 12 34 56 78" pattern="^(?:(?:\+33|0)\s?[1-9](?:[\s.-]?\d{2}){4})$" title="Format attendu : 06 12 34 56 78" value="<?= htmlspecialchars($formateurEnEdition['telephone'] ?? '') ?>" class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <div>
            <label class="block text-xs text-stone-500 mb-1">Rôle</label>
            <select name="role" class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                <option value="formateur" <?= (($formateurEnEdition['role'] ?? 'formateur') === 'formateur') ? 'selected' : '' ?>>Formateur</option>
                <option value="admin" <?= (($formateurEnEdition['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Administrateur</option>
            </select>
        </div>
        <?php if (!$formateurEnEdition): ?>
            <div>
                <input type="password" name="password" placeholder="Mot de passe" required minlength="8"
                    pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$"
                    title="8 caractères minimum, avec au moins une majuscule, une minuscule et un chiffre"
                    class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                <p class="text-xs text-stone-400 mt-1">8 caractères min., avec majuscule, minuscule et chiffre.</p>
            </div>
        <?php endif; ?>
        <input type="text" name="specialites" placeholder="Spécialités (ex: Excel, PHP...)" value="<?= htmlspecialchars($formateurEnEdition['specialites'] ?? '') ?>" class="sm:col-span-2 w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <?php if ($formateurEnEdition): ?><p class="sm:col-span-2 text-xs text-stone-400 -mt-2">Le mot de passe ne se modifie pas ici.</p><?php endif; ?>
        <div class="sm:col-span-2 flex gap-3">
            <button type="submit" class="bg-amber-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-amber-500"><?= $formateurEnEdition ? 'Enregistrer les modifications' : 'Ajouter' ?></button>
            <?php if ($formateurEnEdition): ?><a href="<?= $base ?>" class="text-sm text-stone-500 hover:text-emerald-950 px-4 py-2.5">Annuler</a><?php endif; ?>
        </div>
    </form>
</div>

<div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
    <?php if (empty($formateurs)): ?>
        <p class="text-center text-sm text-stone-400 py-10">Aucun formateur trouvé.</p>
    <?php else: ?>
        <div class="flex flex-col divide-y divide-black/5">
            <?php foreach ($formateurs as $f): ?>
                <div class="flex items-center justify-between gap-3 px-5 py-4 flex-wrap">
                    <div class="min-w-0">
                        <div class="text-sm font-medium text-emerald-950 flex items-center gap-2 truncate">
                            <?= htmlspecialchars($f['prenom'] . ' ' . $f['nom']) ?>
                            <?php if ($f['role'] === 'admin'): ?><span class="text-[10px] font-['IBM_Plex_Mono'] uppercase tracking-wide bg-emerald-950/10 text-emerald-800 px-2 py-0.5 rounded-full shrink-0">Admin</span><?php endif; ?>
                        </div>
                        <div class="text-xs text-stone-400 truncate"><?= htmlspecialchars($f['email']) ?> · <?= htmlspecialchars($f['specialites'] ?: '—') ?></div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <a href="<?= $base ?>&edit=<?= $f['id'] ?>" class="text-sm text-amber-600 hover:text-amber-700 font-medium">Modifier</a>
                        <?php if ((int) $f['id'] !== (int) $_SESSION['user_id']): ?>
                            <form method="POST" action="<?= $base ?>" onsubmit="return confirm('Supprimer ce compte ?');" class="inline">
                                <?= champCsrf() ?>
                                <input type="hidden" name="delete_id" value="<?= $f['id'] ?>">
                                <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium">Supprimer</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>