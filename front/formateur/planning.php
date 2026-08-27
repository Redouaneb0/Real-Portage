<?php
// front/formateur/planning.php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('formateur');

$userId = $_SESSION['user_id'];

$moisParam = $_GET['mois'] ?? date('Y-m');
if (!preg_match('/^\d{4}-\d{2}$/', $moisParam)) { $moisParam = date('Y-m'); }
$premierJourMois = new DateTime($moisParam . '-01');
$moisPrecedent = (clone $premierJourMois)->modify('-1 month')->format('Y-m');
$moisSuivant = (clone $premierJourMois)->modify('+1 month')->format('Y-m');
$nbJoursMois = (int) $premierJourMois->format('t');
$premierJourSemaine = (int) $premierJourMois->format('N');

$stmt = $pdo->prepare(
    "SELECT c.id, c.date_debut, c.date_fin, c.lieu, c.statut, f.titre AS formation_titre
     FROM creneaux c JOIN formations f ON f.id = c.formation_id
     WHERE c.formateur_id = ? AND DATE_FORMAT(c.date_debut, '%Y-%m') = ?
     ORDER BY c.date_debut ASC"
);
$stmt->execute([$userId, $moisParam]);
$creneauxDuMois = $stmt->fetchAll();

$creneauxParJour = [];
foreach ($creneauxDuMois as $c) {
    $jour = (int) date('j', strtotime($c['date_debut']));
    $creneauxParJour[$jour][] = $c;
}

$statuts = ['prevu' => 'Prévu', 'confirme' => 'Confirmé', 'annule' => 'Annulé', 'termine' => 'Terminé'];
$statutsCouleur = ['prevu' => 'D97706', 'confirme' => '052E16', 'annule' => 'DC2626', 'termine' => '78716C'];
$joursLabel = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
$moisLabel = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];

$pageActive = 'formateur/planning';
$pageEyebrow = 'Mon espace';
$pageTitle = 'Mon planning';
require __DIR__ . '/includes/header.php';
?>

<div class="flex items-center justify-between">
    <a href="index.php?page=formateur/planning&mois=<?= $moisPrecedent ?>" class="text-sm font-medium text-stone-500 hover:text-emerald-950 px-3 py-2">← Mois précédent</a>
    <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950"><?= $moisLabel[(int) $premierJourMois->format('n')] . ' ' . $premierJourMois->format('Y') ?></h2>
    <a href="index.php?page=formateur/planning&mois=<?= $moisSuivant ?>" class="text-sm font-medium text-stone-500 hover:text-emerald-950 px-3 py-2">Mois suivant →</a>
</div>

<div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
    <div class="grid grid-cols-7 bg-stone-100 border-b border-black/10">
        <?php foreach ($joursLabel as $jl): ?><div class="text-center text-xs font-semibold text-stone-500 py-2"><?= $jl ?></div><?php endforeach; ?>
    </div>
    <div class="grid grid-cols-7">
        <?php for ($i = 1; $i < $premierJourSemaine; $i++): ?><div class="border-b border-r border-black/5 min-h-[90px] bg-stone-50"></div><?php endfor; ?>
        <?php for ($jour = 1; $jour <= $nbJoursMois; $jour++): ?>
            <div class="border-b border-r border-black/5 min-h-[90px] p-2">
                <div class="text-xs font-semibold text-stone-400 mb-1"><?= $jour ?></div>
                <?php if (!empty($creneauxParJour[$jour])): ?>
                    <?php foreach ($creneauxParJour[$jour] as $c): ?>
                        <div class="mb-1 px-2 py-1 rounded-md text-[10px] leading-tight" style="background-color:#<?= $statutsCouleur[$c['statut']] ?>1A; color:#<?= $statutsCouleur[$c['statut']] ?>;">
                            <div class="font-semibold"><?= date('H:i', strtotime($c['date_debut'])) ?> · <?= htmlspecialchars($c['formation_titre']) ?></div>
                            <?php if ($c['lieu']): ?><div><?= htmlspecialchars($c['lieu']) ?></div><?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endfor; ?>
    </div>
</div>

<div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
    <div class="px-5 py-4 border-b border-black/5">
        <h3 class="font-['Fraunces'] text-base font-semibold text-emerald-950">Détail du mois</h3>
    </div>
    <?php if (empty($creneauxDuMois)): ?>
        <p class="text-center text-sm text-stone-400 py-10">Aucune intervention prévue ce mois-ci.</p>
    <?php else: ?>
        <div class="flex flex-col divide-y divide-black/5">
            <?php foreach ($creneauxDuMois as $c): ?>
                <div class="flex items-center justify-between px-5 py-4 flex-wrap gap-2">
                    <div>
                        <div class="text-sm font-medium text-emerald-950"><?= htmlspecialchars($c['formation_titre']) ?></div>
                        <div class="text-xs text-stone-400"><?= date('d/m/Y', strtotime($c['date_debut'])) ?> · <?= date('H:i', strtotime($c['date_debut'])) ?> – <?= date('H:i', strtotime($c['date_fin'])) ?><?= $c['lieu'] ? ' · ' . htmlspecialchars($c['lieu']) : '' ?></div>
                    </div>
                    <span class="text-[11px] px-2.5 py-1 rounded-full" style="background-color:#<?= $statutsCouleur[$c['statut']] ?>1A; color:#<?= $statutsCouleur[$c['statut']] ?>;"><?= $statuts[$c['statut']] ?? $c['statut'] ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>