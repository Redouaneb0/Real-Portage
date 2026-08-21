<?php
// front/admin/apprenants.php — CRUD complet en PHP classique
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

// On vérifie d'abord que le compte existe toujours en base (déconnexion auto sinon),
// puis on exige la connexion.
verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('admin');

$base = 'index.php?page=admin/apprenants';

$erreur = '';
$succes = '';

// ============================================
// SUPPRESSION
// ============================================
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM apprenants WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: $base&success=deleted");
    exit;
}

// ============================================
// AJOUT ou MODIFICATION (même formulaire)
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $ville = trim($_POST['ville'] ?? '');
    $region = trim($_POST['region'] ?? '');
    $ecole = trim($_POST['ecole'] ?? '');

    if (empty($nom) || empty($prenom)) {
        $erreur = "Le nom et le prénom sont obligatoires.";
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare(
                "UPDATE apprenants SET nom=?, prenom=?, email=?, telephone=?, ville=?, region=?, ecole=? WHERE id=?"
            );
            $stmt->execute([$nom, $prenom, $email, $telephone, $ville, $region, $ecole, $id]);
            header("Location: $base&success=updated");
            exit;
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO apprenants (nom, prenom, email, telephone, ville, region, ecole) VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([$nom, $prenom, $email, $telephone, $ville, $region, $ecole]);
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
        'created' => 'Apprenant ajouté avec succès.',
        'updated' => 'Apprenant modifié avec succès.',
        'deleted' => 'Apprenant supprimé avec succès.',
    ];
    $succes = $messages[$_GET['success']] ?? '';
}

// ============================================
// SI ON MODIFIE : récupérer l'apprenant à pré-remplir
// ============================================
$apprenantEnEdition = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM apprenants WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $apprenantEnEdition = $stmt->fetch();
}

// ============================================
// FILTRES
// ============================================
$filtreRegion = trim($_GET['region'] ?? '');
$filtreVille = trim($_GET['ville'] ?? '');
$filtreEcole = trim($_GET['ecole'] ?? '');
$recherche = trim($_GET['q'] ?? '');

$sql = "SELECT * FROM apprenants WHERE 1=1";
$params = [];

if (!empty($recherche)) {
    $sql .= " AND (nom LIKE ? OR prenom LIKE ?)";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
}
if (!empty($filtreRegion)) { $sql .= " AND region = ?"; $params[] = $filtreRegion; }
if (!empty($filtreVille)) { $sql .= " AND ville = ?"; $params[] = $filtreVille; }
if (!empty($filtreEcole)) { $sql .= " AND ecole = ?"; $params[] = $filtreEcole; }
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$apprenants = $stmt->fetchAll();

$regions = $pdo->query("SELECT DISTINCT region FROM apprenants WHERE region <> '' ORDER BY region")->fetchAll(PDO::FETCH_COLUMN);
$villes = $pdo->query("SELECT DISTINCT ville FROM apprenants WHERE ville <> '' ORDER BY ville")->fetchAll(PDO::FETCH_COLUMN);
$ecoles = $pdo->query("SELECT DISTINCT ecole FROM apprenants WHERE ecole <> '' ORDER BY ecole")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apprenants — Real Portage</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-stone-100 text-stone-900 font-['Inter'] p-6 lg:p-10">

    <div class="max-w-5xl mx-auto flex flex-col gap-6">

        <div class="flex items-center justify-between flex-wrap gap-3">
            <h1 class="font-['Fraunces'] text-2xl font-semibold text-emerald-950">Apprenants</h1>
            <a href="index.php?page=admin/dashboard" class="text-sm text-amber-600 hover:text-amber-700 font-medium">← Retour au tableau de bord</a>
        </div>

        <?php if ($succes): ?>
            <p class="bg-emerald-950/5 text-emerald-800 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($succes) ?></p>
        <?php endif; ?>
        <?php if ($erreur): ?>
            <p class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <!-- ============ FORMULAIRE AJOUT / MODIFICATION ============ -->
        <div class="bg-white border border-black/10 rounded-2xl p-6">
            <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4">
                <?= $apprenantEnEdition ? 'Modifier l’apprenant' : 'Ajouter un apprenant' ?>
            </h2>

            <form method="POST" action="<?= $base ?>" class="grid sm:grid-cols-2 gap-4">
                <?php if ($apprenantEnEdition): ?>
                    <input type="hidden" name="id" value="<?= $apprenantEnEdition['id'] ?>">
                <?php endif; ?>

                <input type="text" name="nom" placeholder="Nom" required
                    value="<?= htmlspecialchars($apprenantEnEdition['nom'] ?? '') ?>"
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <input type="text" name="prenom" placeholder="Prénom" required
                    value="<?= htmlspecialchars($apprenantEnEdition['prenom'] ?? '') ?>"
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <input type="email" name="email" placeholder="Email"
                    value="<?= htmlspecialchars($apprenantEnEdition['email'] ?? '') ?>"
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <input type="tel" name="telephone" placeholder="Téléphone"
                    value="<?= htmlspecialchars($apprenantEnEdition['telephone'] ?? '') ?>"
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <input type="text" name="ville" placeholder="Ville"
                    value="<?= htmlspecialchars($apprenantEnEdition['ville'] ?? '') ?>"
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <input type="text" name="region" placeholder="Région"
                    value="<?= htmlspecialchars($apprenantEnEdition['region'] ?? '') ?>"
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <input type="text" name="ecole" placeholder="École / établissement"
                    value="<?= htmlspecialchars($apprenantEnEdition['ecole'] ?? '') ?>"
                    class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <div class="sm:col-span-2 flex gap-3">
                    <button type="submit" class="bg-amber-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-amber-500">
                        <?= $apprenantEnEdition ? 'Enregistrer les modifications' : 'Ajouter' ?>
                    </button>
                    <?php if ($apprenantEnEdition): ?>
                        <a href="<?= $base ?>" class="text-sm text-stone-500 hover:text-emerald-950 px-4 py-2.5">Annuler</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- ============ FILTRES ============ -->
        <form method="GET" action="index.php" class="flex flex-wrap gap-2">
            <input type="hidden" name="page" value="admin/apprenants">
            <input type="text" name="q" placeholder="Rechercher un nom..." value="<?= htmlspecialchars($recherche) ?>"
                class="bg-white border border-black/10 rounded-full px-4 py-2 text-sm outline-none focus:border-amber-600">

            <select name="region" onchange="this.form.submit()" class="bg-white border border-black/10 rounded-full px-4 py-2 text-sm outline-none">
                <option value="">Toutes les régions</option>
                <?php foreach ($regions as $r): ?>
                    <option value="<?= htmlspecialchars($r) ?>" <?= $filtreRegion === $r ? 'selected' : '' ?>><?= htmlspecialchars($r) ?></option>
                <?php endforeach; ?>
            </select>

            <select name="ville" onchange="this.form.submit()" class="bg-white border border-black/10 rounded-full px-4 py-2 text-sm outline-none">
                <option value="">Toutes les villes</option>
                <?php foreach ($villes as $v): ?>
                    <option value="<?= htmlspecialchars($v) ?>" <?= $filtreVille === $v ? 'selected' : '' ?>><?= htmlspecialchars($v) ?></option>
                <?php endforeach; ?>
            </select>

            <select name="ecole" onchange="this.form.submit()" class="bg-white border border-black/10 rounded-full px-4 py-2 text-sm outline-none">
                <option value="">Toutes les écoles</option>
                <?php foreach ($ecoles as $e): ?>
                    <option value="<?= htmlspecialchars($e) ?>" <?= $filtreEcole === $e ? 'selected' : '' ?>><?= htmlspecialchars($e) ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="bg-emerald-950 text-white text-sm px-5 py-2 rounded-full">Filtrer</button>
            <a href="<?= $base ?>" class="text-sm text-stone-500 px-3 py-2">Réinitialiser</a>
        </form>

        <!-- ============ LISTE ============ -->
        <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
            <?php if (empty($apprenants)): ?>
                <p class="text-center text-sm text-stone-400 py-10">Aucun apprenant trouvé.</p>
            <?php else: ?>
                <div class="flex flex-col divide-y divide-black/5">
                    <?php foreach ($apprenants as $a): ?>
                        <div class="flex items-center justify-between gap-3 px-5 py-4 flex-wrap">
                            <div>
                                <div class="text-sm font-medium text-emerald-950"><?= htmlspecialchars($a['prenom'] . ' ' . $a['nom']) ?></div>
                                <div class="text-xs text-stone-400"><?= htmlspecialchars($a['ville'] ?: '—') ?> · <?= htmlspecialchars($a['ecole'] ?: '—') ?></div>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="<?= $base ?>&edit=<?= $a['id'] ?>" class="text-sm text-amber-600 hover:text-amber-700 font-medium">Modifier</a>
                                <a href="<?= $base ?>&delete=<?= $a['id'] ?>"
                                   onclick="return confirm('Supprimer cet apprenant ?');"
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