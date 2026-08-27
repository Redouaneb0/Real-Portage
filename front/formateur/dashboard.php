<?php
// front/formateur/dashboard.php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('formateur');


$userId = $_SESSION['user_id'];

// Profil connecté (pour l'avatar/nom)
$stmt = $pdo->prepare(
    'SELECT u.email, p.nom, p.prenom, p.specialites
     FROM users u LEFT JOIN profils p ON p.user_id = u.id
     WHERE u.id = ?'
);
$stmt->execute([$userId]);
$profilConnecte = $stmt->fetch();

$nomAffiche = trim(($profilConnecte['prenom'] ?? '') . ' ' . ($profilConnecte['nom'] ?? ''));
if ($nomAffiche === '') {
    $nomAffiche = $profilConnecte['email'] ?? 'Utilisateur';
}
$emailAffiche = $profilConnecte['email'] ?? '';
$initiale     = mb_strtoupper(mb_substr($nomAffiche, 0, 1));

// ============================================
// STATS PERSONNELLES (uniquement les données de ce formateur)
// ============================================
$stmt = $pdo->prepare(
    "SELECT COUNT(DISTINCT formation_id) FROM creneaux WHERE formateur_id = ?"
);
$stmt->execute([$userId]);
$nbFormations = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM creneaux WHERE formateur_id = ? AND date_debut >= NOW()"
);
$stmt->execute([$userId]);
$nbCreneauxAVenir = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM creneaux WHERE formateur_id = ? AND MONTH(date_debut) = MONTH(NOW()) AND YEAR(date_debut) = YEAR(NOW())"
);
$stmt->execute([$userId]);
$nbCreneauxCeMois = (int) $stmt->fetchColumn();

// Prochains créneaux (à venir)
$stmt = $pdo->prepare(
    "SELECT c.date_debut, c.date_fin, c.lieu, c.statut, f.titre AS formation_titre
     FROM creneaux c
     JOIN formations f ON f.id = c.formation_id
     WHERE c.formateur_id = ? AND c.date_debut >= NOW()
     ORDER BY c.date_debut ASC
     LIMIT 6"
);
$stmt->execute([$userId]);
$prochainsCreneaux = $stmt->fetchAll();

// Derniers créneaux passés (historique récent)
$stmt = $pdo->prepare(
    "SELECT c.date_debut, c.lieu, c.statut, f.titre AS formation_titre
     FROM creneaux c
     JOIN formations f ON f.id = c.formation_id
     WHERE c.formateur_id = ? AND c.date_debut < NOW()
     ORDER BY c.date_debut DESC
     LIMIT 5"
);
$stmt->execute([$userId]);
$historiqueRecent = $stmt->fetchAll();

$statuts = ['prevu' => 'Prévu', 'confirme' => 'Confirmé', 'annule' => 'Annulé', 'termine' => 'Terminé'];
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon espace — Real Portage</title>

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

        .nav-soon {
            color: rgba(255, 255, 255, 0.3);
            cursor: default;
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
                <div class="font-['IBM_Plex_Mono'] text-[10px] tracking-[0.18em] uppercase text-amber-400 mt-1">Espace formateur</div>
            </div>
        </div>

        <!--
============================================
NAVIGATION FORMATEUR À JOUR — remplace le <nav> existant
dans front/formateur/dashboard.php ET front/formateur/profil.php
(les 4 nouvelles pages en sont déjà équipées)
============================================
-->
        <nav class="flex-1 px-4 py-6 flex flex-col gap-1">
            <a href="index.php?page=formateur/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-100/65 hover:bg-white/5 hover:text-white transition-colors duration-200">
                Vue d'ensemble
            </a>
            <a href="index.php?page=formateur/planning" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-100/65 hover:bg-white/5 hover:text-white transition-colors duration-200">
                Mon planning
            </a>
            <a href="index.php?page=formateur/ressources" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-100/65 hover:bg-white/5 hover:text-white transition-colors duration-200">
                Ressources pédagogiques
            </a>
            <a href="index.php?page=formateur/documents" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-100/65 hover:bg-white/5 hover:text-white transition-colors duration-200">
                Mes documents
            </a>
        </nav>
        <!--
Pense à ajouter/retirer la classe "bg-white/10 text-white" (au lieu de
"text-stone-100/65 hover:bg-white/5 hover:text-white") sur le lien de la
page courante, pour garder le surlignage de l'onglet actif.
-->

        <a href="index.php?page=formateur/profil" class="px-6 py-5 border-t border-white/10 shrink-0 hover:bg-white/5 transition-colors duration-200">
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
                <div class="font-['IBM_Plex_Mono'] text-[11px] tracking-[0.18em] uppercase text-amber-600">Mon espace</div>
                <h1 class="font-['Fraunces'] text-xl font-semibold text-emerald-950">Bonjour <?= htmlspecialchars(explode(' ', $nomAffiche)[0]) ?></h1>
            </div>
        </header>

        <main class="flex-1 p-5 lg:p-8 flex flex-col gap-6">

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

            <?php if ($profilConnecte['specialites']): ?>
                <div class="bg-white border border-black/10 rounded-2xl p-5">
                    <div class="text-xs text-stone-500 mb-1.5">Vos spécialités</div>
                    <div class="text-sm text-emerald-950 font-medium"><?= htmlspecialchars($profilConnecte['specialites']) ?></div>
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
                                        <div class="text-xs text-stone-400">
                                            <?= date('d/m/Y H:i', strtotime($c['date_debut'])) ?>
                                            <?= $c['lieu'] ? ' · ' . htmlspecialchars($c['lieu']) : '' ?>
                                        </div>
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