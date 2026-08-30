<?php
// front/admin/modules.php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('admin');

$base = 'index.php?page=admin/modules';
$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    verifierCsrf();
    $id = (int) $_POST['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM modules WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: $base&success=deleted");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['titre'])) {
    verifierCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    $titre = trim($_POST['titre'] ?? '');
    $formationId = (int) ($_POST['formation_id'] ?? 0);
    $duree = (int) ($_POST['duree_heures'] ?? 0);

    if (empty($titre) || !$formationId) {
        $erreur = "Le titre et la formation associée sont obligatoires.";
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE modules SET titre=?, formation_id=?, duree_heures=? WHERE id=?");
            $stmt->execute([$titre, $formationId, $duree, $id]);
            header("Location: $base&success=updated");
            exit;
        } else {
            $stmt = $pdo->prepare("INSERT INTO modules (formation_id, titre, duree_heures) VALUES (?, ?, ?)");
            $stmt->execute([$formationId, $titre, $duree]);
            header("Location: $base&success=created");
            exit;
        }
    }
}

if (isset($_GET['success'])) {
    $messages = ['created' => 'Module ajouté avec succès.', 'updated' => 'Module modifié avec succès.', 'deleted' => 'Module supprimé avec succès.'];
    $succes = $messages[$_GET['success']] ?? '';
}

$moduleEnEdition = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM modules WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $moduleEnEdition = $stmt->fetch();
}

$stmt = $pdo->query("SELECT m.id, m.titre, m.duree_heures, m.formation_id, f.titre AS formation_titre FROM modules m JOIN formations f ON f.id = m.formation_id ORDER BY f.titre, m.titre");
$modules = $stmt->fetchAll();
$formations = $pdo->query("SELECT id, titre FROM formations ORDER BY titre")->fetchAll();

$pageActive = 'admin/modules';
$pageEyebrow = 'Gestion';
$pageTitle = 'Modules';
require __DIR__ . '/includes/header.php';
?>

<?php if ($succes): ?><p class="bg-emerald-950/5 text-emerald-800 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($succes) ?></p><?php endif; ?>
<?php if ($erreur): ?><p class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
<?php if (empty($formations)): ?><p class="bg-amber-600/10 text-amber-700 text-sm px-4 py-3 rounded-xl">Aucune formation n'existe encore — crée d'abord une formation avant d'ajouter un module.</p><?php endif; ?>

<div class="bg-white border border-black/10 rounded-2xl p-6">
    <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4"><?= $moduleEnEdition ? 'Modifier le module' : 'Ajouter un module' ?></h2>
    <form method="POST" action="<?= $base ?>" class="grid sm:grid-cols-2 gap-4">
        <?= champCsrf() ?>
        <?php if ($moduleEnEdition): ?><input type="hidden" name="id" value="<?= $moduleEnEdition['id'] ?>"><?php endif; ?>
        <input type="text" name="titre" placeholder="Titre du module" required value="<?= htmlspecialchars($moduleEnEdition['titre'] ?? '') ?>" class="sm:col-span-2 w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <select name="formation_id" required class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
            <option value="">Formation associée</option>
            <?php foreach ($formations as $f): ?><option value="<?= $f['id'] ?>" <?= (isset($moduleEnEdition['formation_id']) && $moduleEnEdition['formation_id'] == $f['id']) ? 'selected' : '' ?>><?= htmlspecialchars($f['titre']) ?></option><?php endforeach; ?>
        </select>
        <input type="number" name="duree_heures" placeholder="Durée (heures)" min="1" value="<?= htmlspecialchars($moduleEnEdition['duree_heures'] ?? '') ?>" class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <div class="sm:col-span-2 flex gap-3">
            <button type="submit" class="bg-amber-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-amber-500"><?= $moduleEnEdition ? 'Enregistrer les modifications' : 'Ajouter' ?></button>
            <?php if ($moduleEnEdition): ?><a href="<?= $base ?>" class="text-sm text-stone-500 hover:text-emerald-950 px-4 py-2.5">Annuler</a><?php endif; ?>
        </div>
    </form>
</div>

<div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
    <?php if (empty($modules)): ?>
        <p class="text-center text-sm text-stone-400 py-10">Aucun module trouvé.</p>
    <?php else: ?>
        <div class="flex flex-col divide-y divide-black/5">
            <?php foreach ($modules as $m): ?>
                <div class="flex items-center justify-between gap-3 px-5 py-4 flex-wrap">
                    <div class="min-w-0">
                        <div class="text-sm font-medium text-emerald-950 truncate"><?= htmlspecialchars($m['titre']) ?></div>
                        <div class="text-xs text-stone-400 truncate"><?= htmlspecialchars($m['formation_titre']) ?> · <?= (int) $m['duree_heures'] ?>h</div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <a href="<?= $base ?>&edit=<?= $m['id'] ?>" class="text-sm text-amber-600 hover:text-amber-700 font-medium">Modifier</a>
                        <form method="POST" action="<?= $base ?>" onsubmit="return confirm('Supprimer ce module ?');" class="inline">
                            <?= champCsrf() ?>
                            <input type="hidden" name="delete_id" value="<?= $m['id'] ?>">
                            <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium">Supprimer</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>