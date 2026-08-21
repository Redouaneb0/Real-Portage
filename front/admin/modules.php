<?php
// front/admin/modules.php — CRUD complet en PHP classique
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

// On vérifie d'abord que le compte existe toujours en base (déconnexion auto sinon),
// puis on exige la connexion.
verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('admin');

$base = 'index.php?page=admin/modules';

$erreur = '';
$succes = '';

// ============================================
// SUPPRESSION
// ============================================
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM modules WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: $base&success=deleted");
    exit;
}

// ============================================
// AJOUT ou MODIFICATION
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

// ============================================
// MESSAGES DE CONFIRMATION
// ============================================
if (isset($_GET['success'])) {
    $messages = [
        'created' => 'Module ajouté avec succès.',
        'updated' => 'Module modifié avec succès.',
        'deleted' => 'Module supprimé avec succès.',
    ];
    $succes = $messages[$_GET['success']] ?? '';
}

// ============================================
// SI ON MODIFIE
// ============================================
$moduleEnEdition = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM modules WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $moduleEnEdition = $stmt->fetch();
}

// ============================================
// LISTE (jointure avec formations)
// ============================================
$stmt = $pdo->query(
    "SELECT m.id, m.titre, m.duree_heures, m.formation_id, f.titre AS formation_titre
     FROM modules m JOIN formations f ON f.id = m.formation_id
     ORDER BY f.titre, m.titre"
);
$modules = $stmt->fetchAll();

// Formations disponibles pour le select
$formations = $pdo->query("SELECT id, titre FROM formations ORDER BY titre")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modules — Real Portage</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-stone-100 text-stone-900 font-['Inter'] p-6 lg:p-10">

    <div class="max-w-5xl mx-auto flex flex-col gap-6">

        <div class="flex items-center justify-between flex-wrap gap-3">
            <h1 class="font-['Fraunces'] text-2xl font-semibold text-emerald-950">Modules</h1>
            <a href="index.php?page=admin/dashboard" class="text-sm text-amber-600 hover:text-amber-700 font-medium">← Retour au tableau de bord</a>
        </div>

        <?php if ($succes): ?>
            <p class="bg-emerald-950/5 text-emerald-800 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($succes) ?></p>
        <?php endif; ?>
        <?php if ($erreur): ?>
            <p class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <?php if (empty($formations)): ?>
            <p class="bg-amber-600/10 text-amber-700 text-sm px-4 py-3 rounded-xl">
                Aucune formation n'existe encore — crée d'abord une formation avant d'ajouter un module.
            </p>
        <?php endif; ?>

        <!-- ============ FORMULAIRE ============ -->
        <div class="bg-white border border-black/10 rounded-2xl p-6">
            <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4">
                <?= $moduleEnEdition ? 'Modifier le module' : 'Ajouter un module' ?>
            </h2>

            <form method="POST" action="<?= $base ?>" class="grid sm:grid-cols-2 gap-4">
                <?php if ($moduleEnEdition): ?>
                    <input type="hidden" name="id" value="<?= $moduleEnEdition['id'] ?>">
                <?php endif; ?>

                <input type="text" name="titre" placeholder="Titre du module" required
                    value="<?= htmlspecialchars($moduleEnEdition['titre'] ?? '') ?>"
                    class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <select name="formation_id" required
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                    <option value="">Formation associée</option>
                    <?php foreach ($formations as $f): ?>
                        <option value="<?= $f['id'] ?>" <?= (isset($moduleEnEdition['formation_id']) && $moduleEnEdition['formation_id'] == $f['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($f['titre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input type="number" name="duree_heures" placeholder="Durée (heures)" min="1"
                    value="<?= htmlspecialchars($moduleEnEdition['duree_heures'] ?? '') ?>"
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <div class="sm:col-span-2 flex gap-3">
                    <button type="submit" class="bg-amber-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-amber-500">
                        <?= $moduleEnEdition ? 'Enregistrer les modifications' : 'Ajouter' ?>
                    </button>
                    <?php if ($moduleEnEdition): ?>
                        <a href="<?= $base ?>" class="text-sm text-stone-500 hover:text-emerald-950 px-4 py-2.5">Annuler</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- ============ LISTE ============ -->
        <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
            <?php if (empty($modules)): ?>
                <p class="text-center text-sm text-stone-400 py-10">Aucun module trouvé.</p>
            <?php else: ?>
                <div class="flex flex-col divide-y divide-black/5">
                    <?php foreach ($modules as $m): ?>
                        <div class="flex items-center justify-between gap-3 px-5 py-4 flex-wrap">
                            <div>
                                <div class="text-sm font-medium text-emerald-950"><?= htmlspecialchars($m['titre']) ?></div>
                                <div class="text-xs text-stone-400"><?= htmlspecialchars($m['formation_titre']) ?> · <?= (int) $m['duree_heures'] ?>h</div>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="<?= $base ?>&edit=<?= $m['id'] ?>" class="text-sm text-amber-600 hover:text-amber-700 font-medium">Modifier</a>
                                <a href="<?= $base ?>&delete=<?= $m['id'] ?>"
                                   onclick="return confirm('Supprimer ce module ?');"
                                   class="text-sm text-red-500 hover:text-red-700 font-medium">Supprimer</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</body>

</html>