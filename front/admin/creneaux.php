<?php
// front/admin/creneaux.php — CRUD complet en PHP classique (journées de cours)
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

// On vérifie d'abord que le compte existe toujours en base (déconnexion auto sinon),
// puis on exige la connexion.
verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('admin');

$base = 'index.php?page=admin/creneaux';

$erreur = '';
$succes = '';

// ============================================
// SUPPRESSION
// ============================================
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM creneaux WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: $base&success=deleted");
    exit;
}

// ============================================
// AJOUT ou MODIFICATION
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $formationId = (int) ($_POST['formation_id'] ?? 0);
    $formateurId = (int) ($_POST['formateur_id'] ?? 0);
    $dateDebut = trim($_POST['date_debut'] ?? '');
    $dateFin = trim($_POST['date_fin'] ?? '');
    $lieu = trim($_POST['lieu'] ?? '');
    $statut = trim($_POST['statut'] ?? 'prevu');

    if (!$formationId || !$formateurId || empty($dateDebut) || empty($dateFin)) {
        $erreur = "Formation, formateur, date de début et date de fin sont obligatoires.";
    } elseif ($dateFin < $dateDebut) {
        $erreur = "La date de fin ne peut pas être avant la date de début.";
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare(
                "UPDATE creneaux SET formation_id=?, formateur_id=?, date_debut=?, date_fin=?, lieu=?, statut=? WHERE id=?"
            );
            $stmt->execute([$formationId, $formateurId, $dateDebut, $dateFin, $lieu, $statut, $id]);
            header("Location: $base&success=updated");
            exit;
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO creneaux (formation_id, formateur_id, date_debut, date_fin, lieu, statut) VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([$formationId, $formateurId, $dateDebut, $dateFin, $lieu, $statut]);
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
        'created' => 'Journée de cours ajoutée avec succès.',
        'updated' => 'Journée de cours modifiée avec succès.',
        'deleted' => 'Journée de cours supprimée avec succès.',
    ];
    $succes = $messages[$_GET['success']] ?? '';
}

// ============================================
// SI ON MODIFIE
// ============================================
$creneauEnEdition = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM creneaux WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $creneauEnEdition = $stmt->fetch();
}

// ============================================
// LISTE (jointure formation + formateur)
// ============================================
$stmt = $pdo->query(
    "SELECT c.id, c.date_debut, c.date_fin, c.lieu, c.statut,
            f.titre AS formation_titre, p.nom AS formateur_nom, p.prenom AS formateur_prenom
     FROM creneaux c
     JOIN formations f ON f.id = c.formation_id
     JOIN users u ON u.id = c.formateur_id
     JOIN profils p ON p.user_id = u.id
     ORDER BY c.date_debut DESC"
);
$creneaux = $stmt->fetchAll();

// Listes pour les selects du formulaire
$formations = $pdo->query("SELECT id, titre FROM formations ORDER BY titre")->fetchAll();
$formateursList = $pdo->query(
    "SELECT u.id, p.nom, p.prenom FROM users u JOIN profils p ON p.user_id = u.id WHERE u.role = 'formateur' ORDER BY p.nom"
)->fetchAll();

$statuts = ['prevu' => 'Prévu', 'confirme' => 'Confirmé', 'annule' => 'Annulé', 'termine' => 'Terminé'];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journées de cours — Real Portage</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-stone-100 text-stone-900 font-['Inter'] p-6 lg:p-10">

    <div class="max-w-5xl mx-auto flex flex-col gap-6">

        <div class="flex items-center justify-between flex-wrap gap-3">
            <h1 class="font-['Fraunces'] text-2xl font-semibold text-emerald-950">Journées de cours</h1>
            <a href="index.php?page=admin/dashboard" class="text-sm text-amber-600 hover:text-amber-700 font-medium">← Retour au tableau de bord</a>
        </div>

        <?php if ($succes): ?>
            <p class="bg-emerald-950/5 text-emerald-800 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($succes) ?></p>
        <?php endif; ?>
        <?php if ($erreur): ?>
            <p class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <?php if (empty($formations) || empty($formateursList)): ?>
            <p class="bg-amber-600/10 text-amber-700 text-sm px-4 py-3 rounded-xl">
                Il faut au moins une formation et un formateur existants avant de créer une journée de cours.
            </p>
        <?php endif; ?>

        <!-- ============ FORMULAIRE ============ -->
        <div class="bg-white border border-black/10 rounded-2xl p-6">
            <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4">
                <?= $creneauEnEdition ? 'Modifier la journée de cours' : 'Ajouter une journée de cours' ?>
            </h2>

            <form method="POST" action="<?= $base ?>" class="grid sm:grid-cols-2 gap-4">
                <?php if ($creneauEnEdition): ?>
                    <input type="hidden" name="id" value="<?= $creneauEnEdition['id'] ?>">
                <?php endif; ?>

                <select name="formation_id" required
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                    <option value="">Formation</option>
                    <?php foreach ($formations as $f): ?>
                        <option value="<?= $f['id'] ?>" <?= (isset($creneauEnEdition['formation_id']) && $creneauEnEdition['formation_id'] == $f['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($f['titre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="formateur_id" required
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                    <option value="">Formateur</option>
                    <?php foreach ($formateursList as $f): ?>
                        <option value="<?= $f['id'] ?>" <?= (isset($creneauEnEdition['formateur_id']) && $creneauEnEdition['formateur_id'] == $f['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($f['prenom'] . ' ' . $f['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div>
                    <label class="block text-xs text-stone-500 mb-1">Date et heure de début</label>
                    <input type="datetime-local" name="date_debut" required
                        value="<?= isset($creneauEnEdition['date_debut']) ? str_replace(' ', 'T', substr($creneauEnEdition['date_debut'], 0, 16)) : '' ?>"
                        class="w-full bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                </div>

                <div>
                    <label class="block text-xs text-stone-500 mb-1">Date et heure de fin</label>
                    <input type="datetime-local" name="date_fin" required
                        value="<?= isset($creneauEnEdition['date_fin']) ? str_replace(' ', 'T', substr($creneauEnEdition['date_fin'], 0, 16)) : '' ?>"
                        class="w-full bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                </div>

                <input type="text" name="lieu" placeholder="Lieu (ex: Salle A)"
                    value="<?= htmlspecialchars($creneauEnEdition['lieu'] ?? '') ?>"
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                <select name="statut"
                    class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                    <?php foreach ($statuts as $val => $label): ?>
                        <option value="<?= $val ?>" <?= (isset($creneauEnEdition['statut']) && $creneauEnEdition['statut'] === $val) ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div class="sm:col-span-2 flex gap-3">
                    <button type="submit" class="bg-amber-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-amber-500">
                        <?= $creneauEnEdition ? 'Enregistrer les modifications' : 'Ajouter' ?>
                    </button>
                    <?php if ($creneauEnEdition): ?>
                        <a href="<?= $base ?>" class="text-sm text-stone-500 hover:text-emerald-950 px-4 py-2.5">Annuler</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- ============ LISTE ============ -->
        <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
            <?php if (empty($creneaux)): ?>
                <p class="text-center text-sm text-stone-400 py-10">Aucune journée de cours trouvée.</p>
            <?php else: ?>
                <div class="flex flex-col divide-y divide-black/5">
                    <?php foreach ($creneaux as $c): ?>
                        <div class="flex items-center justify-between gap-3 px-5 py-4 flex-wrap">
                            <div>
                                <div class="text-sm font-medium text-emerald-950"><?= htmlspecialchars($c['formation_titre']) ?></div>
                                <div class="text-xs text-stone-400">
                                    <?= htmlspecialchars($c['formateur_prenom'] . ' ' . $c['formateur_nom']) ?> ·
                                    <?= date('d/m/Y H:i', strtotime($c['date_debut'])) ?> → <?= date('d/m/Y H:i', strtotime($c['date_fin'])) ?>
                                    <?= $c['lieu'] ? ' · ' . htmlspecialchars($c['lieu']) : '' ?>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs bg-stone-100 border border-black/5 px-2.5 py-1 rounded-full text-stone-600">
                                    <?= $statuts[$c['statut']] ?? $c['statut'] ?>
                                </span>
                                <a href="<?= $base ?>&edit=<?= $c['id'] ?>" class="text-sm text-amber-600 hover:text-amber-700 font-medium">Modifier</a>
                                <a href="<?= $base ?>&delete=<?= $c['id'] ?>"
                                   onclick="return confirm('Supprimer cette journée de cours ?');"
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