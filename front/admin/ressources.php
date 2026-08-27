<?php
// front/admin/ressources.php — CRUD des ressources pédagogiques
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';
require_once __DIR__ . '/../../back/config/upload.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('admin');

$base = 'index.php?page=admin/ressources';
$erreur = '';
$succes = '';

// ============================================
// SUPPRESSION
// ============================================
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("SELECT nom_fichier FROM ressources_pedagogiques WHERE id = ?");
    $stmt->execute([$id]);
    $r = $stmt->fetch();
    if ($r) {
        $chemin = __DIR__ . '/../../back/uploads/ressources/' . $r['nom_fichier'];
        if (file_exists($chemin)) {
            unlink($chemin);
        }
        $stmt = $pdo->prepare("DELETE FROM ressources_pedagogiques WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: $base&success=deleted");
    exit;
}

// ============================================
// AJOUT
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $moduleId = (int) ($_POST['module_id'] ?? 0);
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (!$moduleId || empty($titre)) {
        $erreur = "Le module et le titre sont obligatoires.";
    } else {
        $resultat = traiterUpload(
            $_FILES['fichier'] ?? [],
            ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png'],
            15, // 15 Mo max — supports de cours souvent plus lourds qu'un document administratif
            __DIR__ . '/../../back/uploads/ressources'
        );

        if (!$resultat['success']) {
            $erreur = $resultat['erreur'];
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO ressources_pedagogiques (module_id, titre, description, nom_fichier, nom_original)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([$moduleId, $titre, $description, $resultat['nom_fichier'], $resultat['nom_original']]);
            header("Location: $base&success=created");
            exit;
        }
    }
}

if (isset($_GET['success'])) {
    $messages = ['created' => 'Ressource ajoutée avec succès.', 'deleted' => 'Ressource supprimée.'];
    $succes = $messages[$_GET['success']] ?? '';
}

// Modules disponibles pour le select (avec le nom de leur formation, pour s'y retrouver)
$modules = $pdo->query(
    "SELECT m.id, m.titre, f.titre AS formation_titre
     FROM modules m JOIN formations f ON f.id = m.formation_id
     ORDER BY f.titre, m.titre"
)->fetchAll();

// Filtre optionnel par module
$filtreModule = (int) ($_GET['module'] ?? 0);
$sql = "SELECT r.*, m.titre AS module_titre, f.titre AS formation_titre
        FROM ressources_pedagogiques r
        JOIN modules m ON m.id = r.module_id
        JOIN formations f ON f.id = m.formation_id";
$params = [];
if ($filtreModule) {
    $sql .= " WHERE r.module_id = ?";
    $params[] = $filtreModule;
}
$sql .= " ORDER BY f.titre, m.titre, r.titre";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$ressources = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ressources pédagogiques — Real Portage</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-stone-100 text-stone-900 font-['Inter'] p-6 lg:p-10">

    <div class="max-w-5xl mx-auto flex flex-col gap-6">

        <div class="flex items-center justify-between flex-wrap gap-3">
            <h1 class="font-['Fraunces'] text-2xl font-semibold text-emerald-950">Ressources pédagogiques</h1>
            <a href="index.php?page=admin/dashboard" class="text-sm text-amber-600 hover:text-amber-700 font-medium">← Retour au tableau de bord</a>
        </div>

        <?php if ($succes): ?>
            <p class="bg-emerald-950/5 text-emerald-800 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($succes) ?></p>
        <?php endif; ?>
        <?php if ($erreur): ?>
            <p class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <?php if (empty($modules)): ?>
            <p class="bg-amber-600/10 text-amber-700 text-sm px-4 py-3 rounded-xl">
                Aucun module n'existe encore — crée d'abord une formation et un module avant d'ajouter une ressource.
            </p>
        <?php endif; ?>

        <!-- ============ FORMULAIRE D'AJOUT ============ -->
        <div class="bg-white border border-black/10 rounded-2xl p-6">
            <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4">Ajouter une ressource</h2>
            <form method="POST" enctype="multipart/form-data" action="<?= $base ?>" class="grid sm:grid-cols-2 gap-4">
                <select name="module_id" required class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                    <option value="">Module associé</option>
                    <?php foreach ($modules as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['formation_titre'] . ' — ' . $m['titre']) ?></option>
                    <?php endforeach; ?>
                </select>

                <input type="text" name="titre" placeholder="Titre de la ressource" required
                    class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <textarea name="description" placeholder="Description (facultatif)" rows="2"
                    class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600"></textarea>

                <input type="file" name="fichier" required accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png"
                    class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-3 py-2 text-sm outline-none focus:border-amber-600">

                <button type="submit" class="sm:col-span-2 bg-amber-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-amber-500 w-fit">
                    Ajouter la ressource
                </button>
                <p class="sm:col-span-2 text-xs text-stone-400 -mt-2">Formats acceptés : PDF, Word, PowerPoint, images — 15 Mo maximum.</p>
            </form>
        </div>

        <!-- ============ FILTRE ============ -->
        <form method="GET" action="index.php" class="flex gap-2">
            <input type="hidden" name="page" value="admin/ressources">
            <select name="module" onchange="this.form.submit()" class="bg-white border border-black/10 rounded-full px-4 py-2 text-sm outline-none">
                <option value="">Tous les modules</option>
                <?php foreach ($modules as $m): ?>
                    <option value="<?= $m['id'] ?>" <?= $filtreModule === $m['id'] ? 'selected' : '' ?>><?= htmlspecialchars($m['formation_titre'] . ' — ' . $m['titre']) ?></option>
                <?php endforeach; ?>
            </select>
        </form>

        <!-- ============ LISTE ============ -->
        <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
            <?php if (empty($ressources)): ?>
                <p class="text-center text-sm text-stone-400 py-10">Aucune ressource trouvée.</p>
            <?php else: ?>
                <div class="flex flex-col divide-y divide-black/5">
                    <?php foreach ($ressources as $r): ?>
                        <div class="flex items-center justify-between px-5 py-4 flex-wrap gap-3">
                            <div>
                                <div class="text-sm font-medium text-emerald-950"><?= htmlspecialchars($r['titre']) ?></div>
                                <div class="text-xs text-stone-400">
                                    <?= htmlspecialchars($r['formation_titre']) ?> — <?= htmlspecialchars($r['module_titre']) ?>
                                    <?= $r['description'] ? ' · ' . htmlspecialchars($r['description']) : '' ?>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="index.php?page=document-fichier&id=<?= $r['id'] ?>&type=ressource&action=view" target="_blank" class="text-sm text-stone-500 hover:text-emerald-950 font-medium">Aperçu</a>
                                <a href="index.php?page=document-fichier&id=<?= $r['id'] ?>&type=ressource&action=download" class="text-sm text-amber-600 hover:text-amber-700 font-medium">Télécharger</a>
                                <a href="<?= $base ?>&delete=<?= $r['id'] ?>" onclick="return confirm('Supprimer cette ressource ?');" class="text-sm text-red-500 hover:text-red-700 font-medium">Supprimer</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</body>
</html>