<?php
// front/formateur/ressources.php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('formateur');

$userId = $_SESSION['user_id'];

// Ressources des modules appartenant aux formations que ce formateur enseigne
// (déduites via les créneaux qui lui sont assignés)
$stmt = $pdo->prepare(
    "SELECT r.id, r.titre, r.description, r.nom_fichier, r.nom_original, r.created_at,
            m.titre AS module_titre, f.titre AS formation_titre
     FROM ressources_pedagogiques r
     JOIN modules m ON m.id = r.module_id
     JOIN formations f ON f.id = m.formation_id
     WHERE f.id IN (
        SELECT DISTINCT formation_id FROM creneaux WHERE formateur_id = ?
     )
     ORDER BY f.titre, m.titre, r.titre"
);
$stmt->execute([$userId]);
$ressources = $stmt->fetchAll();

// Regroupement par formation puis module pour l'affichage
$groupes = [];
foreach ($ressources as $r) {
    $groupes[$r['formation_titre']][$r['module_titre']][] = $r;
}

$stmt = $pdo->prepare('SELECT u.email, p.nom, p.prenom FROM users u LEFT JOIN profils p ON p.user_id = u.id WHERE u.id = ?');
$stmt->execute([$userId]);
$profil = $stmt->fetch();
$nomAffiche = trim(($profil['prenom'] ?? '') . ' ' . ($profil['nom'] ?? '')) ?: ($profil['email'] ?? 'Utilisateur');
$initiale = mb_strtoupper(mb_substr($nomAffiche, 0, 1));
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

<body class="bg-stone-100 text-stone-900 font-['Inter']">

    <div id="overlay" class="fixed inset-0 bg-emerald-950/40 z-30 hidden lg:hidden"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 w-72 bg-blue-950 text-stone-100 z-40 flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-300">
        <div class="flex items-center gap-2 px-6 h-20 border-b border-white/10 shrink-0">
            <img src="asset/images/Logo Real-Portage.png" alt="Real Portage" class="w-9 h-9">
            <div>
                <div class="font-['Fraunces'] font-semibold text-white leading-none">Real Portage</div>
                <div class="font-['IBM_Plex_Mono'] text-[10px] tracking-[0.18em] uppercase text-amber-400 mt-1">Espace formateur</div>
            </div>
        </div>
        <nav class="flex-1 px-4 py-6 flex flex-col gap-1">
            <a href="index.php?page=formateur/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-100/65 hover:bg-white/5 hover:text-white transition-colors duration-200">Vue d'ensemble</a>
            <a href="index.php?page=formateur/planning" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-100/65 hover:bg-white/5 hover:text-white transition-colors duration-200">Mon planning</a>
            <a href="index.php?page=formateur/ressources" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium bg-white/10 text-white transition-colors duration-200">Ressources pédagogiques</a>
            <a href="index.php?page=formateur/documents" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-100/65 hover:bg-white/5 hover:text-white transition-colors duration-200">Mes documents</a>
        </nav>
        <a href="index.php?page=formateur/profil" class="px-6 py-5 border-t border-white/10 shrink-0 hover:bg-white/5 transition-colors duration-200">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-amber-600 flex items-center justify-center font-['Fraunces'] text-sm font-semibold text-white"><?= htmlspecialchars($initiale) ?></div>
                <div class="text-sm">
                    <div class="font-medium text-white leading-none"><?= htmlspecialchars($nomAffiche) ?></div>
                    <div class="text-stone-100/50 text-xs mt-1"><?= htmlspecialchars($profil['email'] ?? '') ?></div>
                </div>
            </div>
        </a>
    </aside>

    <div class="lg:ml-72 min-h-screen flex flex-col">
        <header class="sticky top-0 z-20 bg-stone-100/90 backdrop-blur border-b border-black/10 px-6 h-20 flex items-center gap-4">
            <button id="menuBtn" class="lg:hidden text-emerald-950">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
            <div>
                <div class="font-['IBM_Plex_Mono'] text-[11px] tracking-[0.18em] uppercase text-amber-600">Mon espace</div>
                <h1 class="font-['Fraunces'] text-xl font-semibold text-emerald-950">Ressources pédagogiques</h1>
            </div>
        </header>

        <main class="flex-1 p-5 lg:p-8">
            <?php if (empty($groupes)): ?>
                <div class="bg-white border border-black/10 rounded-2xl p-10 text-center">
                    <p class="text-sm text-stone-400">Aucune ressource disponible pour le moment. Les supports de cours des formations que vous enseignez apparaîtront ici dès qu'ils seront ajoutés par l'administrateur.</p>
                </div>
            <?php else: ?>
                <?php foreach ($groupes as $formationTitre => $modules): ?>
                    <div class="mb-8">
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
                                                <?php if ($r['description']): ?>
                                                    <div class="text-xs text-stone-400 mt-0.5"><?= htmlspecialchars($r['description']) ?></div>
                                                <?php endif; ?>
                                            </div>
                                            <a href="index.php?page=document-fichier&id=<?= $r['id'] ?>&type=ressource&action=download"
                                                class="text-sm text-amber-600 hover:text-amber-700 font-medium shrink-0">Télécharger</a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        document.getElementById('menuBtn').addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        });
        overlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });
    </script>
</body>

</html>