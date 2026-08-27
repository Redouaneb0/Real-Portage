<?php
// front/admin/planning.php — calendrier global (tous formateurs confondus)
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('admin');

// Mois affiché
$moisParam = $_GET['mois'] ?? date('Y-m');
if (!preg_match('/^\d{4}-\d{2}$/', $moisParam)) {
    $moisParam = date('Y-m');
}
$premierJourMois = new DateTime($moisParam . '-01');
$moisPrecedent = (clone $premierJourMois)->modify('-1 month')->format('Y-m');
$moisSuivant = (clone $premierJourMois)->modify('+1 month')->format('Y-m');
$nbJoursMois = (int) $premierJourMois->format('t');
$premierJourSemaine = (int) $premierJourMois->format('N');

// Filtre optionnel par formateur
$filtreFormateur = (int) ($_GET['formateur'] ?? 0);

$sql = "SELECT c.id, c.date_debut, c.date_fin, c.lieu, c.statut, c.formateur_id,
               f.titre AS formation_titre, p.nom AS formateur_nom, p.prenom AS formateur_prenom
        FROM creneaux c
        JOIN formations f ON f.id = c.formation_id
        JOIN users u ON u.id = c.formateur_id
        JOIN profils p ON p.user_id = u.id
        WHERE DATE_FORMAT(c.date_debut, '%Y-%m') = ?";
$params = [$moisParam];
if ($filtreFormateur) {
    $sql .= " AND c.formateur_id = ?";
    $params[] = $filtreFormateur;
}
$sql .= " ORDER BY c.date_debut ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$creneauxDuMois = $stmt->fetchAll();

$creneauxParJour = [];
foreach ($creneauxDuMois as $c) {
    $jour = (int) date('j', strtotime($c['date_debut']));
    $creneauxParJour[$jour][] = $c;
}

$formateursList = $pdo->query(
    "SELECT u.id, p.nom, p.prenom FROM users u JOIN profils p ON p.user_id = u.id WHERE u.role = 'formateur' ORDER BY p.nom"
)->fetchAll();

$statuts = ['prevu' => 'Prévu', 'confirme' => 'Confirmé', 'annule' => 'Annulé', 'termine' => 'Terminé'];
$statutsCouleur = ['prevu' => 'D97706', 'confirme' => '052E16', 'annule' => 'DC2626', 'termine' => '78716C'];
$joursLabel = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
$moisLabel = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planning — Real Portage</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-900 font-['Inter'] p-6 lg:p-10">

    <div class="max-w-6xl mx-auto flex flex-col gap-6">

        <div class="flex items-center justify-between flex-wrap gap-3">
            <h1 class="font-['Fraunces'] text-2xl font-semibold text-emerald-950">Planning des formateurs</h1>
            <a href="index.php?page=admin/dashboard" class="text-sm text-amber-600 hover:text-amber-700 font-medium">← Retour au tableau de bord</a>
        </div>

        <!-- Filtre formateur -->
        <form method="GET" action="index.php" class="flex gap-2">
            <input type="hidden" name="page" value="admin/planning">
            <input type="hidden" name="mois" value="<?= $moisParam ?>">
            <select name="formateur" onchange="this.form.submit()" class="bg-white border border-black/10 rounded-full px-4 py-2 text-sm outline-none">
                <option value="">Tous les formateurs</option>
                <?php foreach ($formateursList as $f): ?>
                    <option value="<?= $f['id'] ?>" <?= $filtreFormateur === $f['id'] ? 'selected' : '' ?>><?= htmlspecialchars($f['prenom'] . ' ' . $f['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </form>

        <!-- Navigation mois -->
        <div class="flex items-center justify-between">
            <a href="index.php?page=admin/planning&mois=<?= $moisPrecedent ?>&formateur=<?= $filtreFormateur ?>" class="text-sm font-medium text-stone-500 hover:text-emerald-950 px-3 py-2">← Mois précédent</a>
            <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950"><?= $moisLabel[(int) $premierJourMois->format('n')] . ' ' . $premierJourMois->format('Y') ?></h2>
            <a href="index.php?page=admin/planning&mois=<?= $moisSuivant ?>&formateur=<?= $filtreFormateur ?>" class="text-sm font-medium text-stone-500 hover:text-emerald-950 px-3 py-2">Mois suivant →</a>
        </div>

        <!-- Grille calendrier -->
        <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
            <div class="grid grid-cols-7 bg-stone-100 border-b border-black/10">
                <?php foreach ($joursLabel as $jl): ?>
                    <div class="text-center text-xs font-semibold text-stone-500 py-2"><?= $jl ?></div>
                <?php endforeach; ?>
            </div>
            <div class="grid grid-cols-7">
                <?php for ($i = 1; $i < $premierJourSemaine; $i++): ?>
                    <div class="border-b border-r border-black/5 min-h-[100px] bg-stone-50"></div>
                <?php endfor; ?>

                <?php for ($jour = 1; $jour <= $nbJoursMois; $jour++): ?>
                    <div class="border-b border-r border-black/5 min-h-[100px] p-2">
                        <div class="text-xs font-semibold text-stone-400 mb-1"><?= $jour ?></div>
                        <?php if (!empty($creneauxParJour[$jour])): ?>
                            <?php foreach ($creneauxParJour[$jour] as $c): ?>
                                <a href="index.php?page=admin/creneaux&edit=<?= $c['id'] ?>"
                                   class="block mb-1 px-2 py-1 rounded-md text-[10px] leading-tight hover:opacity-75 transition-opacity"
                                   style="background-color:#<?= $statutsCouleur[$c['statut']] ?>1A; color:#<?= $statutsCouleur[$c['statut']] ?>;">
                                    <div class="font-semibold"><?= date('H:i', strtotime($c['date_debut'])) ?> · <?= htmlspecialchars($c['formateur_prenom'] . ' ' . $c['formateur_nom']) ?></div>
                                    <div><?= htmlspecialchars($c['formation_titre']) ?></div>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Légende -->
        <div class="flex items-center gap-4 flex-wrap">
            <?php foreach ($statuts as $val => $label): ?>
                <div class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full" style="background-color:#<?= $statutsCouleur[$val] ?>;"></span>
                    <span class="text-xs text-stone-500"><?= $label ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Liste détaillée -->
        <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-black/5">
                <h3 class="font-['Fraunces'] text-base font-semibold text-emerald-950">Détail du mois</h3>
            </div>
            <?php if (empty($creneauxDuMois)): ?>
                <p class="text-center text-sm text-stone-400 py-10">Aucun créneau ce mois-ci.</p>
            <?php else: ?>
                <div class="flex flex-col divide-y divide-black/5">
                    <?php foreach ($creneauxDuMois as $c): ?>
                        <div class="flex items-center justify-between px-5 py-4 flex-wrap gap-2">
                            <div>
                                <div class="text-sm font-medium text-emerald-950"><?= htmlspecialchars($c['formation_titre']) ?></div>
                                <div class="text-xs text-stone-400">
                                    <?= htmlspecialchars($c['formateur_prenom'] . ' ' . $c['formateur_nom']) ?> ·
                                    <?= date('d/m/Y', strtotime($c['date_debut'])) ?> ·
                                    <?= date('H:i', strtotime($c['date_debut'])) ?> – <?= date('H:i', strtotime($c['date_fin'])) ?>
                                    <?= $c['lieu'] ? ' · ' . htmlspecialchars($c['lieu']) : '' ?>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-[11px] px-2.5 py-1 rounded-full" style="background-color:#<?= $statutsCouleur[$c['statut']] ?>1A; color:#<?= $statutsCouleur[$c['statut']] ?>;">
                                    <?= $statuts[$c['statut']] ?? $c['statut'] ?>
                                </span>
                                <a href="index.php?page=admin/creneaux&edit=<?= $c['id'] ?>" class="text-sm text-amber-600 hover:text-amber-700 font-medium">Modifier</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</body>
</html>