<?php
// front/formateur/dashboard.php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('formateur');

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT COUNT(DISTINCT formation_id) FROM creneaux WHERE formateur_id = ?");
$stmt->execute([$userId]);
$nbFormations = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM creneaux WHERE formateur_id = ? AND date_debut >= NOW()");
$stmt->execute([$userId]);
$nbCreneauxAVenir = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM creneaux WHERE formateur_id = ? AND MONTH(date_debut) = MONTH(NOW()) AND YEAR(date_debut) = YEAR(NOW())");
$stmt->execute([$userId]);
$nbCreneauxCeMois = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare(
    "SELECT c.date_debut, c.date_fin, c.lieu, c.statut, f.titre AS formation_titre
     FROM creneaux c JOIN formations f ON f.id = c.formation_id
     WHERE c.formateur_id = ? AND c.date_debut >= NOW() ORDER BY c.date_debut ASC LIMIT 6"
);
$stmt->execute([$userId]);
$prochainsCreneaux = $stmt->fetchAll();

$stmt = $pdo->prepare(
    "SELECT c.date_debut, c.lieu, c.statut, f.titre AS formation_titre
     FROM creneaux c JOIN formations f ON f.id = c.formation_id
     WHERE c.formateur_id = ? AND c.date_debut < NOW() ORDER BY c.date_debut DESC LIMIT 5"
);
$stmt->execute([$userId]);
$historiqueRecent = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT specialites FROM profils WHERE user_id = ?');
$stmt->execute([$userId]);
$specialites = $stmt->fetchColumn();

$statuts = ['prevu' => 'Prévu', 'confirme' => 'Confirmé', 'annule' => 'Annulé', 'termine' => 'Terminé'];

$stmt = $pdo->prepare('SELECT prenom FROM profils WHERE user_id = ?');
$stmt->execute([$userId]);
$prenomConnecte = $stmt->fetchColumn() ?: '';

$pageActive = 'formateur/dashboard';
$pageEyebrow = 'Mon espace';
$pageTitle = 'Bonjour ' . ($prenomConnecte ?: '');
require __DIR__ . '/includes/header.php';
?>

<div class="grid grid-cols-3 gap-4">
    <div class="bg-white border border-black/10 rounded-2xl p-5">
        <div class="font-['Fraunces'] text-3xl text-emerald-950"><?= $nbFormations ?></div>
        <div class="text-xs text-stone-500 mt-1">Formation<?= $nbFormations > 1 ? 's' : '' ?> enseignée<?= $nbFormations > 1 ? 's' : '' ?></div>
    </div>
    <div class="bg-white border border-black/10 rounded-2xl p-5">
        <div class="font-['Fraunces'] text-3xl text-emerald-950"><?= $nbCreneauxAVenir ?></div>
        <div class="text-xs text-stone-500 mt-1">Cours à venir</div>
    </div>
    <div class="bg-white border border-black/10 rounded-2xl p-5">
        <div class="font-['Fraunces'] text-3xl text-emerald-950"><?= $nbCreneauxCeMois ?></div>
        <div class="text-xs text-stone-500 mt-1">Ce mois-ci</div>
    </div>
</div>

<?php if ($specialites): ?>
    <div class="bg-white border border-black/10 rounded-2xl p-5">
        <div class="text-xs text-stone-500 mb-1.5">Vos spécialités</div>
        <div class="text-sm text-emerald-950 font-medium"><?= htmlspecialchars($specialites) ?></div>
    </div>
<?php endif; ?>

<div class="grid lg:grid-cols-2 gap-4">
    <div class="bg-white border border-black/10 rounded-2xl p-6">
        <h3 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4">Mes prochains cours</h3>
        <?php if (empty($prochainsCreneaux)): ?>
            <p class="text-sm text-stone-400">Aucun cours prévu pour le moment.</p>
        <?php else: ?>
            <div class="flex flex-col divide-y divide-black/5">
                <?php foreach ($prochainsCreneaux as $c): ?>
                    <div class="flex items-center justify-between py-3 gap-3">
                        <div>
                            <div class="text-sm font-medium text-emerald-950"><?= htmlspecialchars($c['formation_titre']) ?></div>
                            <div class="text-xs text-stone-400"><?= date('d/m/Y H:i', strtotime($c['date_debut'])) ?><?= $c['lieu'] ? ' · ' . htmlspecialchars($c['lieu']) : '' ?></div>
                        </div>
                        <span class="text-[11px] bg-amber-600/10 text-amber-700 px-2.5 py-1 rounded-full shrink-0"><?= $statuts[$c['statut']] ?? $c['statut'] ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="bg-white border border-black/10 rounded-2xl p-6">
        <h3 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4">Historique récent</h3>
        <?php if (empty($historiqueRecent)): ?>
            <p class="text-sm text-stone-400">Aucun cours passé pour le moment.</p>
        <?php else: ?>
            <div class="flex flex-col divide-y divide-black/5">
                <?php foreach ($historiqueRecent as $c): ?>
                    <div class="flex items-center justify-between py-3 gap-3">
                        <div>
                            <div class="text-sm font-medium text-emerald-950"><?= htmlspecialchars($c['formation_titre']) ?></div>
                            <div class="text-xs text-stone-400"><?= date('d/m/Y', strtotime($c['date_debut'])) ?><?= $c['lieu'] ? ' · ' . htmlspecialchars($c['lieu']) : '' ?></div>
                        </div>
                        <span class="text-[11px] bg-stone-100 border border-black/5 text-stone-500 px-2.5 py-1 rounded-full shrink-0"><?= $statuts[$c['statut']] ?? $c['statut'] ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>