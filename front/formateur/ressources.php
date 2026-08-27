<?php
// front/formateur/ressources.php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('formateur');

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare(
    "SELECT r.id, r.titre, r.description, r.nom_fichier, r.nom_original, r.created_at,
            m.titre AS module_titre, f.titre AS formation_titre
     FROM ressources_pedagogiques r
     JOIN modules m ON m.id = r.module_id
     JOIN formations f ON f.id = m.formation_id
     WHERE f.id IN (SELECT DISTINCT formation_id FROM creneaux WHERE formateur_id = ?)
     ORDER BY f.titre, m.titre, r.titre"
);
$stmt->execute([$userId]);
$ressources = $stmt->fetchAll();

$groupes = [];
foreach ($ressources as $r) {
    $groupes[$r['formation_titre']][$r['module_titre']][] = $r;
}

$pageActive = 'formateur/ressources';
$pageEyebrow = 'Mon espace';
$pageTitle = 'Ressources pédagogiques';
require __DIR__ . '/includes/header.php';
?>

<?php if (empty($groupes)): ?>
    <div class="bg-white border border-black/10 rounded-2xl p-10 text-center">
        <p class="text-sm text-stone-400">Aucune ressource disponible pour le moment. Les supports de cours des formations que vous enseignez apparaîtront ici dès qu'ils seront ajoutés par l'administrateur.</p>
    </div>
<?php else: ?>
    <?php foreach ($groupes as $formationTitre => $modules): ?>
        <div>
            <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-3"><?= htmlspecialchars($formationTitre) ?></h2>
            <?php foreach ($modules as $moduleTitre => $items): ?>
                <div class="bg-white border border-black/10 rounded-2xl overflow-hidden mb-3">
                    <div class="px-5 py-3 bg-stone-50 border-b border-black/5">
                        <span class="text-sm font-medium text-emerald-950"><?= htmlspecialchars($moduleTitre) ?></span>
                    </div>
                    <div class="flex flex-col divide-y divide-black/5">
                        <?php foreach ($items as $r): ?>
                            <div class="flex items-center justify-between px-5 py-4 flex-wrap gap-2">
                                <div>
                                    <div class="text-sm font-medium text-emerald-950"><?= htmlspecialchars($r['titre']) ?></div>
                                    <?php if ($r['description']): ?><div class="text-xs text-stone-400 mt-0.5"><?= htmlspecialchars($r['description']) ?></div><?php endif; ?>
                                </div>
                                <a href="index.php?page=document-fichier&id=<?= $r['id'] ?>&type=ressource&action=download" class="text-sm text-amber-600 hover:text-amber-700 font-medium shrink-0">Télécharger</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>