<?php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

// On vérifie d'abord que le compte existe toujours en base (déconnexion auto sinon),
// puis on exige la connexion : ça couvre à la fois "jamais connecté" et "compte supprimé/désactivé".
verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('admin');

// Récupération des infos du profil connecté pour l'affichage (avatar, nom, email).
$stmt = $pdo->prepare(
    'SELECT u.email, p.nom, p.prenom
     FROM users u
     LEFT JOIN profils p ON p.user_id = u.id
     WHERE u.id = ?'
);
$stmt->execute([$_SESSION['user_id']]);
$profilConnecte = $stmt->fetch();

$nomAffiche = trim(($profilConnecte['prenom'] ?? '') . ' ' . ($profilConnecte['nom'] ?? ''));
if ($nomAffiche === '') {
    $nomAffiche = $profilConnecte['email'] ?? 'Utilisateur';
}
$emailAffiche = $profilConnecte['email'] ?? '';
$initiale     = mb_strtoupper(mb_substr($nomAffiche, 0, 1));

$page = $_GET['page'] ?? 'admin/dashboard';

// ============================================
// STATS RÉELLES (comptages en base)
// ============================================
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

// ============================================
// NAVIGATION (pour le surlignage du lien actif)
// ============================================
$nav = [
    'admin/dashboard'  => ["Vue d'ensemble", 'M3 3h7v9H3V3zM14 3h7v5h-7V3zM14 12h7v9h-7v-9zM3 16h7v5H3v-5z'],
    'admin/apprenants' => ['Apprenants', 'M9 8a3.2 3.2 0 100-6.4 3.2 3.2 0 000 6.4zM2.5 20c0-3.6 2.9-6.2 6.5-6.2s6.5 2.6 6.5 6.2'],
    'admin/formations' => ['Formations', 'M4 19.5A2.5 2.5 0 016.5 17H20V4H6.5A2.5 2.5 0 004 6.5v13z'],
    'admin/modules'    => ['Modules', 'M4 19.5A2.5 2.5 0 016.5 17H20V4H6.5A2.5 2.5 0 004 6.5v13zM8 8h8M8 12h8M8 16h5'],
    'admin/creneaux'   => ['Journées de cours', 'M6 2v3M18 2v3M3 9h18M4 5h16a1 1 0 011 1v13a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1z'],
    'admin/documents'  => ['Documents', 'M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z M14 2v6h6'],
    'admin/ressources' => ['Ressources pédagogiques', 'M4 19.5A2.5 2.5 0 016.5 17H20V4H6.5A2.5 2.5 0 004 6.5v13zM8 8h8M8 12h8M8 16h5'],
    'admin/planning' => ['Planning', 'M6 2v3M18 2v3M3 9h18M4 5h16a1 1 0 011 1v13a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1z'],
];

// La gestion des formateurs est réservée aux administrateurs.
if (estAdmin()) {
    $nav['admin/formateurs'] = ['Formateurs', 'M12 8a3.5 3.5 0 100-7 3.5 3.5 0 000 7zM4.5 20c0-4.1 3.4-7 7.5-7s7.5 2.9 7.5 7'];
}
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord — Real Portage</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300..700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.15);
            border-radius: 8px;
        }

        .active-nav {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.65);
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
        }
    </style>
</head>

<body class="bg-stone-100 text-stone-900 antialiased font-['Inter'] selection:bg-amber-400 selection:text-emerald-950">

    <div id="overlay" class="fixed inset-0 bg-emerald-950/40 z-30 hidden lg:hidden"></div>

    <!-- ============ SIDEBAR ============ -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 w-72 bg-blue-950 text-stone-100 z-40 flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-300">

        <div class="flex items-center gap-2 px-6 h-20 border-b border-white/10 shrink-0">
            <a href="index.php?page=home"><img src="asset/images/Logo Real-Portage.png" alt="Real Portage" class="w-9 h-9 hover:scale-110"></a>
            <div>
                <div class="font-['Fraunces'] font-semibold text-white leading-none">Real Portage</div>
                <div class="font-['IBM_Plex_Mono'] text-[10px] tracking-[0.18em] uppercase text-amber-400 mt-1">Espace admin</div>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 flex flex-col gap-1">
            <?php foreach ($nav as $key => [$label, $iconPath]): ?>
                <a href="index.php?page=<?= $key ?>"
                    class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors duration-200 <?= $page === $key ? 'active-nav' : '' ?>">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="<?= $iconPath ?>" />
                    </svg>
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <a href="index.php?page=admin/profil" class="px-6 py-5 border-t border-white/10 shrink-0 hover:bg-white/5 transition-colors duration-200">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-amber-600 flex items-center justify-center font-['Fraunces'] text-sm font-semibold text-white"><?= htmlspecialchars($initiale) ?></div>
                <div class="text-sm">
                    <div class="font-medium text-white leading-none"><?= htmlspecialchars($nomAffiche) ?></div>
                    <div class="text-stone-100/50 text-xs mt-1"><?= htmlspecialchars($emailAffiche) ?></div>
                </div>
            </div>
        </a>
    </aside>

    <!-- ============ CONTENU ============ -->
    <div class="lg:ml-72 min-h-screen flex flex-col">

        <header class="sticky top-0 z-20 bg-stone-100/90 backdrop-blur border-b border-black/10 px-6 h-20 flex items-center gap-4">
            <button id="menuBtn" class="lg:hidden text-emerald-950">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
            <div>
                <div class="font-['IBM_Plex_Mono'] text-[11px] tracking-[0.18em] uppercase text-amber-600">Tableau de bord</div>
                <h1 class="font-['Fraunces'] text-xl font-semibold text-emerald-950">Vue d'ensemble</h1>
            </div>
        </header>

        <main class="flex-1 p-5 lg:p-8 flex flex-col gap-6">

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="index.php?page=admin/apprenants" class="bg-white border border-black/10 rounded-2xl p-5 hover:border-amber-600 transition-colors duration-200">
                    <div class="font-['Fraunces'] text-3xl text-emerald-950"><?= $nbApprenants ?></div>
                    <div class="text-xs text-stone-500 mt-1">Apprenants</div>
                </a>
                <?php if (estAdmin()): ?>
                    <a href="index.php?page=admin/formateurs" class="bg-white border border-black/10 rounded-2xl p-5 hover:border-amber-600 transition-colors duration-200">
                        <div class="font-['Fraunces'] text-3xl text-emerald-950"><?= $nbFormateurs ?></div>
                        <div class="text-xs text-stone-500 mt-1">Formateurs</div>
                    </a>
                <?php else: ?>
                    <div class="bg-white border border-black/10 rounded-2xl p-5">
                        <div class="font-['Fraunces'] text-3xl text-emerald-950"><?= $nbFormateurs ?></div>
                        <div class="text-xs text-stone-500 mt-1">Formateurs</div>
                    </div>
                <?php endif; ?>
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