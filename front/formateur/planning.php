<?php
// front/formateur/planning.php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('formateur');

$userId = $_SESSION['user_id'];

// Mois affiché (par défaut : le mois en cours), navigable via ?mois=YYYY-MM
$moisParam = $_GET['mois'] ?? date('Y-m');
if (!preg_match('/^\d{4}-\d{2}$/', $moisParam)) {
    $moisParam = date('Y-m');
}
$premierJourMois = new DateTime($moisParam . '-01');
$moisPrecedent = (clone $premierJourMois)->modify('-1 month')->format('Y-m');
$moisSuivant = (clone $premierJourMois)->modify('+1 month')->format('Y-m');
$nbJoursMois = (int) $premierJourMois->format('t');
$premierJourSemaine = (int) $premierJourMois->format('N'); // 1 (lundi) à 7 (dimanche)

// Récupération des créneaux du formateur pour ce mois
$stmt = $pdo->prepare(
    "SELECT c.id, c.date_debut, c.date_fin, c.lieu, c.statut, f.titre AS formation_titre
     FROM creneaux c
     JOIN formations f ON f.id = c.formation_id
     WHERE c.formateur_id = ?
       AND DATE_FORMAT(c.date_debut, '%Y-%m') = ?
     ORDER BY c.date_debut ASC"
);
$stmt->execute([$userId, $moisParam]);
$creneauxDuMois = $stmt->fetchAll();

// Regroupement par jour (clé = numéro du jour dans le mois)
$creneauxParJour = [];
foreach ($creneauxDuMois as $c) {
    $jour = (int) date('j', strtotime($c['date_debut']));
    $creneauxParJour[$jour][] = $c;
}

// Profil pour la sidebar
$stmt = $pdo->prepare('SELECT u.email, p.nom, p.prenom FROM users u LEFT JOIN profils p ON p.user_id = u.id WHERE u.id = ?');
$stmt->execute([$userId]);
$profil = $stmt->fetch();
$nomAffiche = trim(($profil['prenom'] ?? '') . ' ' . ($profil['nom'] ?? '')) ?: ($profil['email'] ?? 'Utilisateur');
$initiale = mb_strtoupper(mb_substr($nomAffiche, 0, 1));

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
    <title>Mon planning — Real Portage</title>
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
            <a href="index.php?page=formateur/planning" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium bg-white/10 text-white transition-colors duration-200">Mon planning</a>
            <a href="index.php?page=formateur/ressources" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-100/65 hover:bg-white/5 hover:text-white transition-colors duration-200">Ressources pédagogiques</a>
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
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <div>
                <div class="font-['IBM_Plex_Mono'] text-[11px] tracking-[0.18em] uppercase text-amber-600">Mon espace</div>
                <h1 class="font-['Fraunces'] text-xl font-semibold text-emerald-950">Mon planning</h1>
            </div>
        </header>

        <main class="flex-1 p-5 lg:p-8">

            <!-- Navigation mois -->
            <div class="flex items-center justify-between mb-5">
                <a href="index.php?page=formateur/planning&mois=<?= $moisPrecedent ?>" class="text-sm font-medium text-stone-500 hover:text-emerald-950 px-3 py-2">← Mois précédent</a>
                <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950"><?= $moisLabel[(int) $premierJourMois->format('n')] . ' ' . $premierJourMois->format('Y') ?></h2>
                <a href="index.php?page=formateur/planning&mois=<?= $moisSuivant ?>" class="text-sm font-medium text-stone-500 hover:text-emerald-950 px-3 py-2">Mois suivant →</a>
            </div>

            <!-- Grille calendrier -->
            <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
                <div class="grid grid-cols-7 bg-stone-100 border-b border-black/10">
                    <?php foreach ($joursLabel as $jl): ?>
                        <div class="text-center text-xs font-semibold text-stone-500 py-2"><?= $jl ?></div>
                    <?php endforeach; ?>
                </div>
                <div class="grid grid-cols-7">
                    <?php
                    // Cases vides avant le 1er du mois
                    for ($i = 1; $i < $premierJourSemaine; $i++):
                    ?>
                        <div class="border-b border-r border-black/5 min-h-[90px] bg-stone-50"></div>
                    <?php endfor; ?>

                    <?php for ($jour = 1; $jour <= $nbJoursMois; $jour++): ?>
                        <div class="border-b border-r border-black/5 min-h-[90px] p-2 align-top">
                            <div class="text-xs font-semibold text-stone-400 mb-1"><?= $jour ?></div>
                            <?php if (!empty($creneauxParJour[$jour])): ?>
                                <?php foreach ($creneauxParJour[$jour] as $c): ?>
                                    <div class="mb-1 px-2 py-1 rounded-md text-[10px] leading-tight"
                                         style="background-color:#<?= $statutsCouleur[$c['statut']] ?>1A; color:#<?= $statutsCouleur[$c['statut']] ?>;">
                                        <div class="font-semibold"><?= date('H:i', strtotime($c['date_debut'])) ?> · <?= htmlspecialchars($c['formation_titre']) ?></div>
                                        <?php if ($c['lieu']): ?><div><?= htmlspecialchars($c['lieu']) ?></div><?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Liste détaillée du mois -->
            <div class="bg-white border border-black/10 rounded-2xl mt-6 overflow-hidden">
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
                                    <div class="text-xs text-stone-400">
                                        <?= date('d/m/Y', strtotime($c['date_debut'])) ?> ·
                                        <?= date('H:i', strtotime($c['date_debut'])) ?> – <?= date('H:i', strtotime($c['date_fin'])) ?>
                                        <?= $c['lieu'] ? ' · ' . htmlspecialchars($c['lieu']) : '' ?>
                                    </div>
                                </div>
                                <span class="text-[11px] px-2.5 py-1 rounded-full" style="background-color:#<?= $statutsCouleur[$c['statut']] ?>1A; color:#<?= $statutsCouleur[$c['statut']] ?>;">
                                    <?= $statuts[$c['statut']] ?? $c['statut'] ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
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