<?php
// front/admin/documents.php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';
require_once __DIR__ . '/../../back/config/upload.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('admin');

$base = 'index.php?page=admin/documents';
$erreur = '';
$succes = '';

$typesLabels = [
    'bulletin_paie' => 'Bulletin de paie',
    'ordonnance' => 'Ordonnance',
    'cv' => 'CV',
    'attestation' => 'Attestation',
    'autre' => 'Autre document',
];
$moisNoms = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];

// ============================================
// SUPPRESSION
// ============================================
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("SELECT nom_fichier FROM documents WHERE id = ?");
    $stmt->execute([$id]);
    $doc = $stmt->fetch();
    if ($doc) {
        $chemin = __DIR__ . '/../../back/uploads/documents/' . $doc['nom_fichier'];
        if (file_exists($chemin)) { unlink($chemin); }
        $stmt = $pdo->prepare("DELETE FROM documents WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: $base&success=deleted");
    exit;
}

// ============================================
// AJOUT (dépôt d'un document par l'admin)
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formateurId = (int) ($_POST['formateur_id'] ?? 0);
    $type = $_POST['type'] ?? 'autre';
    $titre = trim($_POST['titre'] ?? '');
    $mois = $type === 'bulletin_paie' ? (int) ($_POST['mois'] ?? 0) : null;
    $annee = $type === 'bulletin_paie' ? (int) ($_POST['annee'] ?? 0) : null;

    if (!$formateurId || empty($titre)) {
        $erreur = "Le formateur et le titre sont obligatoires.";
    } else {
        $resultat = traiterUpload(
            $_FILES['document'] ?? [],
            ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'],
            5,
            __DIR__ . '/../../back/uploads/documents'
        );

        if (!$resultat['success']) {
            $erreur = $resultat['erreur'];
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO documents (formateur_id, depose_par, type, titre, nom_fichier, nom_original, mois, annee)
                 VALUES (?, 'admin', ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([$formateurId, $type, $titre, $resultat['nom_fichier'], $resultat['nom_original'], $mois, $annee]);
            header("Location: $base&success=created");
            exit;
        }
    }
}

if (isset($_GET['success'])) {
    $messages = ['created' => 'Document déposé avec succès.', 'deleted' => 'Document supprimé.'];
    $succes = $messages[$_GET['success']] ?? '';
}

// Liste des formateurs pour le select
$formateurs = $pdo->query(
    "SELECT u.id, p.nom, p.prenom FROM users u JOIN profils p ON p.user_id = u.id WHERE u.role = 'formateur' ORDER BY p.nom"
)->fetchAll();

// Filtre par formateur (optionnel)
$filtreFormateur = (int) ($_GET['formateur'] ?? 0);
$sql = "SELECT d.*, p.nom, p.prenom
        FROM documents d
        JOIN users u ON u.id = d.formateur_id
        JOIN profils p ON p.user_id = u.id";
$params = [];
if ($filtreFormateur) {
    $sql .= " WHERE d.formateur_id = ?";
    $params[] = $filtreFormateur;
}
$sql .= " ORDER BY d.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$documents = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documents — Real Portage</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-900 font-['Inter'] p-6 lg:p-10">

    <div class="max-w-5xl mx-auto flex flex-col gap-6">

        <div class="flex items-center justify-between flex-wrap gap-3">
            <h1 class="font-['Fraunces'] text-2xl font-semibold text-emerald-950">Documents des formateurs</h1>
            <a href="index.php?page=admin/dashboard" class="text-sm text-amber-600 hover:text-amber-700 font-medium">← Retour au tableau de bord</a>
        </div>

        <?php if ($succes): ?>
            <p class="bg-emerald-950/5 text-emerald-800 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($succes) ?></p>
        <?php endif; ?>
        <?php if ($erreur): ?>
            <p class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <?php if (empty($formateurs)): ?>
            <p class="bg-amber-600/10 text-amber-700 text-sm px-4 py-3 rounded-xl">Aucun formateur n'existe encore — ajoutez-en un avant de déposer un document.</p>
        <?php endif; ?>

        <!-- ============ FORMULAIRE DE DÉPÔT ============ -->
        <div class="bg-white border border-black/10 rounded-2xl p-6">
            <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4">Déposer un document pour un formateur</h2>
            <form method="POST" enctype="multipart/form-data" action="<?= $base ?>" class="grid sm:grid-cols-2 gap-4" id="docForm">
                <select name="formateur_id" required class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                    <option value="">Formateur concerné</option>
                    <?php foreach ($formateurs as $f): ?>
                        <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['prenom'] . ' ' . $f['nom']) ?></option>
                    <?php endforeach; ?>
                </select>

                <select name="type" id="typeSelect" required class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                    <?php foreach ($typesLabels as $val => $label): ?>
                        <option value="<?= $val ?>"><?= $label ?></option>
                    <?php endforeach; ?>
                </select>

                <input type="text" name="titre" placeholder="Titre du document" required
                    class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <div id="champsMois" class="hidden sm:col-span-2 grid grid-cols-2 gap-4">
                    <select name="mois" class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                        <?php foreach ($moisNoms as $i => $nom): if ($i === 0) continue; ?>
                            <option value="<?= $i ?>"><?= $nom ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="number" name="annee" placeholder="Année" value="<?= date('Y') ?>" min="2020" max="2100"
                        class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                </div>

                <input type="file" name="document" required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                    class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-3 py-2 text-sm outline-none focus:border-amber-600">

                <button type="submit" class="sm:col-span-2 bg-amber-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-amber-500 w-fit">
                    Déposer le document
                </button>
            </form>
        </div>

        <!-- ============ FILTRE ============ -->
        <form method="GET" action="index.php" class="flex gap-2">
            <input type="hidden" name="page" value="admin/documents">
            <select name="formateur" onchange="this.form.submit()" class="bg-white border border-black/10 rounded-full px-4 py-2 text-sm outline-none">
                <option value="">Tous les formateurs</option>
                <?php foreach ($formateurs as $f): ?>
                    <option value="<?= $f['id'] ?>" <?= $filtreFormateur === $f['id'] ? 'selected' : '' ?>><?= htmlspecialchars($f['prenom'] . ' ' . $f['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </form>

        <!-- ============ LISTE ============ -->
        <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
            <?php if (empty($documents)): ?>
                <p class="text-center text-sm text-stone-400 py-10">Aucun document trouvé.</p>
            <?php else: ?>
                <div class="flex flex-col divide-y divide-black/5">
                    <?php foreach ($documents as $d): ?>
                        <div class="flex items-center justify-between px-5 py-4 flex-wrap gap-3">
                            <div>
                                <div class="text-sm font-medium text-emerald-950">
                                    <?= htmlspecialchars($d['titre']) ?>
                                    <?php if ($d['type'] === 'bulletin_paie' && $d['mois'] && $d['annee']): ?>
                                        <span class="text-stone-400 font-normal">— <?= $moisNoms[(int) $d['mois']] ?> <?= $d['annee'] ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-xs text-stone-400">
                                    <?= htmlspecialchars($d['prenom'] . ' ' . $d['nom']) ?> ·
                                    <?= $typesLabels[$d['type']] ?? $d['type'] ?> ·
                                    déposé par <?= $d['depose_par'] === 'admin' ? "l'administrateur" : 'le formateur' ?> ·
                                    <?= date('d/m/Y', strtotime($d['created_at'])) ?>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="index.php?page=document-fichier&id=<?= $d['id'] ?>&action=view" target="_blank" class="text-sm text-stone-500 hover:text-emerald-950 font-medium">Aperçu</a>
                                <a href="index.php?page=document-fichier&id=<?= $d['id'] ?>&action=download" class="text-sm text-amber-600 hover:text-amber-700 font-medium">Télécharger</a>
                                <a href="<?= $base ?>&delete=<?= $d['id'] ?>" onclick="return confirm('Supprimer ce document ?');" class="text-sm text-red-500 hover:text-red-700 font-medium">Supprimer</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <script>
        const typeSelect = document.getElementById('typeSelect');
        const champsMois = document.getElementById('champsMois');
        function toggleChampsMois() {
            champsMois.classList.toggle('hidden', typeSelect.value !== 'bulletin_paie');
        }
        typeSelect.addEventListener('change', toggleChampsMois);
        toggleChampsMois();
    </script>
</body>
</html>