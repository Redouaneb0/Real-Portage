<?php
// front/admin/dashboard.php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('admin');

$nbApprenants = (int) $pdo->query("SELECT COUNT(*) FROM apprenants")->fetchColumn();
$nbFormateurs = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'formateur'")->fetchColumn();
$nbFormations = (int) $pdo->query("SELECT COUNT(*) FROM formations")->fetchColumn();
$nbModules    = (int) $pdo->query("SELECT COUNT(*) FROM modules")->fetchColumn();

$derniersApprenants = $pdo->query(
    "SELECT nom, prenom, ville, ecole, created_at FROM apprenants ORDER BY created_at DESC LIMIT 5"
)->fetchAll();

$prochainsCreneaux = $pdo->query(
    "SELECT c.date_debut, c.lieu, c.statut, f.titre AS formation_titre, p.nom, p.prenom
     FROM creneaux c
     JOIN formations f ON f.id = c.formation_id
     JOIN users u ON u.id = c.formateur_id
     JOIN profils p ON p.user_id = u.id
     WHERE c.date_debut >= NOW()
     ORDER BY c.date_debut ASC LIMIT 5"
)->fetchAll();

$statuts = ['prevu' => 'Prévu', 'confirme' => 'Confirmé', 'annule' => 'Annulé', 'termine' => 'Terminé'];

$pageActive = 'admin/dashboard';
$pageEyebrow = 'Tableau de bord';
$pageTitle = "Vue d'ensemble";
require __DIR__ . '/includes/header.php';
?>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <a href="index.php?page=admin/apprenants" class="bg-white border border-black/10 rounded-2xl p-5 hover:border-amber-600 transition-colors duration-200">
        <div class="font-['Fraunces'] text-3xl text-emerald-950"><?= $nbApprenants ?></div>
        <div class="text-xs text-stone-500 mt-1">Apprenants</div>
    </a>
    <a href="index.php?page=admin/formateurs" class="bg-white border border-black/10 rounded-2xl p-5 hover:border-amber-600 transition-colors duration-200">
        <div class="font-['Fraunces'] text-3xl text-emerald-950"><?= $nbFormateurs ?></div>
        <div class="text-xs text-stone-500 mt-1">Formateurs</div>
    </a>
    <a href="index.php?page=admin/formations" class="bg-white border border-black/10 rounded-2xl p-5 hover:border-amber-600 transition-colors duration-200">
        <div class="font-['Fraunces'] text-3xl text-emerald-950"><?= $nbFormations ?></div>
        <div class="text-xs text-stone-500 mt-1">Formations</div>
    </a>
    <a href="index.php?page=admin/modules" class="bg-white border border-black/10 rounded-2xl p-5 hover:border-amber-600 transition-colors duration-200">
        <div class="font-['Fraunces'] text-3xl text-emerald-950"><?= $nbModules ?></div>
        <div class="text-xs text-stone-500 mt-1">Modules</div>
    </a>
</div>

<div class="grid lg:grid-cols-2 gap-4">
    <div class="bg-white border border-black/10 rounded-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-['Fraunces'] text-lg font-semibold text-emerald-950">Derniers apprenants inscrits</h3>
            <a href="index.php?page=admin/apprenants" class="text-xs text-amber-600 hover:text-amber-700 font-medium">Voir tout</a>
        </div>
        <?php if (empty($derniersApprenants)): ?>
            <p class="text-sm text-stone-400">Aucun apprenant pour le moment.</p>
        <?php else: ?>
            <div class="flex flex-col divide-y divide-black/5">
                <?php foreach ($derniersApprenants as $a): ?>
                    <div class="flex items-center justify-between py-3">
                        <div>
                            <div class="text-sm font-medium text-emerald-950"><?= htmlspecialchars($a['prenom'] . ' ' . $a['nom']) ?></div>
                            <div class="text-xs text-stone-400"><?= htmlspecialchars($a['ville'] ?: '—') ?> · <?= htmlspecialchars($a['ecole'] ?: '—') ?></div>
                        </div>
                        <span class="font-['IBM_Plex_Mono'] text-[11px] text-stone-400"><?= date('d/m/Y', strtotime($a['created_at'])) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="bg-white border border-black/10 rounded-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-['Fraunces'] text-lg font-semibold text-emerald-950">Prochaines journées de cours</h3>
            <a href="index.php?page=admin/creneaux" class="text-xs text-amber-600 hover:text-amber-700 font-medium">Voir tout</a>
        </div>
        <?php if (empty($prochainsCreneaux)): ?>
            <p class="text-sm text-stone-400">Aucune journée de cours à venir.</p>
        <?php else: ?>
            <div class="flex flex-col divide-y divide-black/5">
                <?php foreach ($prochainsCreneaux as $c): ?>
                    <div class="flex items-center justify-between py-3">
                        <div>
                            <div class="text-sm font-medium text-emerald-950"><?= htmlspecialchars($c['formation_titre']) ?></div>
                            <div class="text-xs text-stone-400"><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?> · <?= date('d/m/Y H:i', strtotime($c['date_debut'])) ?></div>
                        </div>
                        <span class="text-[11px] bg-amber-600/10 text-amber-700 px-2.5 py-1 rounded-full"><?= $statuts[$c['statut']] ?? $c['statut'] ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>