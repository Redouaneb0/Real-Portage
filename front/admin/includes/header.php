<?php
// front/admin/includes/header.php
$pageEyebrow = $pageEyebrow ?? 'Gestion';

$stmt = $pdo->prepare('SELECT u.email, p.nom, p.prenom FROM users u LEFT JOIN profils p ON p.user_id = u.id WHERE u.id = ?');
$stmt->execute([$_SESSION['user_id']]);
$profilConnecte = $stmt->fetch();
$nomAffiche = trim(($profilConnecte['prenom'] ?? '') . ' ' . ($profilConnecte['nom'] ?? '')) ?: ($profilConnecte['email'] ?? 'Admin');
$initiale = mb_strtoupper(mb_substr($nomAffiche, 0, 1));

$nav = [
    'admin/dashboard'  => ["Vue d'ensemble", 'M3 3h7v9H3V3zM14 3h7v5h-7V3zM14 12h7v9h-7v-9zM3 16h7v5H3v-5z'],
    'admin/planning'   => ['Planning', 'M6 2v3M18 2v3M3 9h18M4 5h16a1 1 0 011 1v13a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1z'],
    'admin/apprenants' => ['Apprenants', 'M9 8a3.2 3.2 0 100-6.4 3.2 3.2 0 000 6.4zM2.5 20c0-3.6 2.9-6.2 6.5-6.2s6.5 2.6 6.5 6.2'],
    'admin/formations' => ['Formations', 'M4 19.5A2.5 2.5 0 016.5 17H20V4H6.5A2.5 2.5 0 004 6.5v13z'],
    'admin/modules'    => ['Modules', 'M4 19.5A2.5 2.5 0 016.5 17H20V4H6.5A2.5 2.5 0 004 6.5v13zM8 8h8M8 12h8M8 16h5'],
    'admin/ressources' => ['Ressources pédagogiques', 'M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z M14 2v6h6'],
    'admin/formateurs' => ['Formateurs', 'M12 8a3.5 3.5 0 100-7 3.5 3.5 0 000 7zM4.5 20c0-4.1 3.4-7 7.5-7s7.5 2.9 7.5 7'],
    'admin/creneaux'   => ['Journées de cours', 'M6 2v3M18 2v3M3 9h18M4 5h16a1 1 0 011 1v13a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1z'],
    'admin/documents'  => ['Documents', 'M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z M14 2v6h6'],
];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — Real Portage</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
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
    </style>
</head>

<body class="bg-stone-100 text-stone-900 antialiased font-['Inter']">

    <div id="overlay" class="fixed inset-0 bg-emerald-950/40 z-30 hidden lg:hidden"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 w-72 bg-blue-950 text-stone-100 z-40 flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-300">
        <div class="flex items-center gap-2 px-6 h-20 border-b border-white/10 shrink-0">
            <a href="index.php?=home.php"><img src="asset/images/Logo Real-Portage.png" alt="Real Portage" class="w-9 h-9"></a>
            <div>
                <div class="font-['Fraunces'] font-semibold text-white leading-none">Real Portage</div>
                <div class="font-['IBM_Plex_Mono'] text-[10px] tracking-[0.18em] uppercase text-amber-400 mt-1">Espace admin</div>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 flex flex-col gap-1 overflow-y-auto">
            <?php foreach ($nav as $key => [$label, $iconPath]): ?>
                <a href="index.php?page=<?= $key ?>"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors duration-200 <?= $pageActive === $key ? 'bg-white/10 text-white' : 'text-stone-100/65 hover:bg-white/5 hover:text-white' ?>">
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
                    <div class="text-stone-100/50 text-xs mt-1"><?= htmlspecialchars($profilConnecte['email'] ?? '') ?></div>
                </div>
            </div>
        </a>
    </aside>

    <div class="lg:ml-72 min-h-screen flex flex-col">
        <header class="sticky top-0 z-20 bg-stone-100/90 backdrop-blur border-b border-black/10 px-6 h-20 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <button id="menuBtn" class="lg:hidden text-emerald-950">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
                <div>
                    <div class="font-['IBM_Plex_Mono'] text-[11px] tracking-[0.18em] uppercase text-amber-600"><?= htmlspecialchars($pageEyebrow) ?></div>
                    <h1 class="font-['Fraunces'] text-xl font-semibold text-emerald-950"><?= htmlspecialchars($pageTitle) ?></h1>
                </div>
            </div>

            <a href="index.php?page=logout" title="Se déconnecter"
                class="flex items-center gap-2 text-sm font-medium text-stone-500 hover:text-red-600 transition-colors duration-200 px-3 py-2 rounded-full hover:bg-red-50">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4" />
                    <path d="M16 17l5-5-5-5" />
                    <path d="M21 12H9" />
                </svg>
                <span class="hidden sm:inline">Déconnexion</span>
            </a>
        </header>

        <main class="flex-1 p-5 lg:p-8">
            <div class="max-w-5xl flex flex-col gap-6">