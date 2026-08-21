<?php
// front/admin/formations.php — CRUD complet en PHP classique
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('admin');

$base = 'index.php?page=admin/formations';

$erreur = '';
$succes = '';

// ============================================
// SUPPRESSION
// ============================================
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM formations WHERE id = ?");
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
    $description = trim($_POST['description'] ?? '');
    $duree = (int) ($_POST['duree_heures'] ?? 0);

    if (empty($titre)) {
        $erreur = "Le titre de la formation est obligatoire.";
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE formations SET titre=?, description=?, duree_heures=? WHERE id=?");
            $stmt->execute([$titre, $description, $duree, $id]);
            header("Location: $base&success=updated");
            exit;
        } else {
            $stmt = $pdo->prepare("INSERT INTO formations (titre, description, duree_heures) VALUES (?, ?, ?)");
            $stmt->execute([$titre, $description, $duree]);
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
        'created' => 'Formation ajoutée avec succès.',
        'updated' => 'Formation modifiée avec succès.',
        'deleted' => 'Formation supprimée avec succès (ses modules et créneaux liés ont aussi été supprimés).',
    ];
    $succes = $messages[$_GET['success']] ?? '';
}

// ============================================
// SI ON MODIFIE
// ============================================
$formationEnEdition = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM formations WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $formationEnEdition = $stmt->fetch();
}

// ============================================
// LISTE (avec nombre de modules et de créneaux liés, pour info)
// ============================================
$stmt = $pdo->query(
    "SELECT f.*,
            (SELECT COUNT(*) FROM modules m WHERE m.formation_id = f.id) AS nb_modules,
            (SELECT COUNT(*) FROM creneaux c WHERE c.formation_id = f.id) AS nb_creneaux
     FROM formations f
     ORDER BY f.titre ASC"
);
$formations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formations — Real Portage</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-stone-100 text-stone-900 font-['Inter'] p-6 lg:p-10">

    <div class="max-w-5xl mx-auto flex flex-col gap-6">

        <div class="flex items-center justify-between flex-wrap gap-3">
            <h1 class="font-['Fraunces'] text-2xl font-semibold text-emerald-950">Formations</h1>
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
                <?= $formationEnEdition ? 'Modifier la formation' : 'Ajouter une formation' ?>
            </h2>

            <form method="POST" action="<?= $base ?>" class="grid sm:grid-cols-2 gap-4">
                <?php if ($formationEnEdition): ?>
                    <input type="hidden" name="id" value="<?= $formationEnEdition['id'] ?>">
                <?php endif; ?>

                <input type="text" name="titre" placeholder="Titre de la formation" required
                    value="<?= htmlspecialchars($formationEnEdition['titre'] ?? '') ?>"
                    class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <textarea name="description" placeholder="Description" rows="3"
                    class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600"><?= htmlspecialchars($formationEnEdition['description'] ?? '') ?></textarea>

                <input type="number" name="duree_heures" placeholder="Durée totale (heures)" min="1"
                    value="<?= htmlspecialchars($formationEnEdition['duree_heures'] ?? '') ?>"
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <div class="sm:col-span-2 flex gap-3">
                    <button type="submit" class="bg-amber-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-amber-500">
                        <?= $formationEnEdition ? 'Enregistrer les modifications' : 'Ajouter' ?>
                    </button>
                    <?php if ($formationEnEdition): ?>
                        <a href="<?= $base ?>" class="text-sm text-stone-500 hover:text-emerald-950 px-4 py-2.5">Annuler</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- ============ LISTE ============ -->
        <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
            <?php if (empty($formations)): ?>
                <p class="text-center text-sm text-stone-400 py-10">Aucune formation trouvée.</p>
            <?php else: ?>
                <div class="flex flex-col divide-y divide-black/5">
                    <?php foreach ($formations as $f): ?>
                        <div class="flex items-center justify-between gap-3 px-5 py-4 flex-wrap">
                            <div>
                                <div class="text-sm font-medium text-emerald-950"><?= htmlspecialchars($f['titre']) ?></div>
                                <div class="text-xs text-stone-400">
                                    <?= (int) $f['duree_heures'] ?>h ·
                                    <?= (int) $f['nb_modules'] ?> module<?= $f['nb_modules'] > 1 ? 's' : '' ?> ·
                                    <?= (int) $f['nb_creneaux'] ?> journée<?= $f['nb_creneaux'] > 1 ? 's' : '' ?> de cours
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="<?= $base ?>&edit=<?= $f['id'] ?>" class="text-sm text-amber-600 hover:text-amber-700 font-medium">Modifier</a>
                                <a href="<?= $base ?>&delete=<?= $f['id'] ?>"
                                   onclick="return confirm('Supprimer cette formation ? Ses modules et créneaux liés seront aussi supprimés.');"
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