<?php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

// On vérifie d'abord que le compte existe toujours en base (déconnexion auto sinon),
// puis on exige la connexion : ça couvre à la fois "jamais connecté" et "compte supprimé/désactivé".
verifierCompteEnBase($pdo);
exigerConnexion();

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
$emailAffiche  = $profilConnecte['email'] ?? '';
$initiale      = mb_strtoupper(mb_substr($nomAffiche, 0, 1));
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
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.15); border-radius: 8px; }
    </style>
</head>

<body class="bg-stone-100 text-stone-900 antialiased font-['Inter'] selection:bg-amber-400 selection:text-emerald-950">

    <!-- ============ OVERLAY MOBILE ============ -->
    <div id="overlay" class="fixed inset-0 bg-emerald-950/40 z-30 hidden lg:hidden"></div>

    <!-- ============ SIDEBAR ============ -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 w-72 bg-blue-950 text-stone-100 z-40 flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-300">

        <div class="flex items-center gap-2 px-6 h-20 border-b border-white/10 shrink-0">
            <img src="asset/images/Logo Real-Portage.png" alt="Real Portage" class="w-9 h-9">
            <div>
                <div class="font-['Fraunces'] font-semibold text-white leading-none">Real Portage</div>
                <div class="font-['IBM_Plex_Mono'] text-[10px] tracking-[0.18em] uppercase text-amber-400 mt-1">Espace admin</div>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 flex flex-col gap-1" id="navLinks">
            <button data-view="overview" class="nav-link active-nav flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors duration-200">
                <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
                Vue d'ensemble
            </button>
            <button data-view="apprenants" class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors duration-200">
                <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="9" cy="8" r="3.2"/><path d="M2.5 20c0-3.6 2.9-6.2 6.5-6.2s6.5 2.6 6.5 6.2"/><circle cx="17.5" cy="7.5" r="2.6"/><path d="M15.5 13.6c2.9.4 5 2.7 5 6.4"/></svg>
                Apprenants
            </button>
            <button data-view="formations" class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors duration-200">
                <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V4H6.5A2.5 2.5 0 0 0 4 6.5v13z"/><path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20"/></svg>
                Formations &amp; modules
            </button>
            <button data-view="formateurs" class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors duration-200">
                <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="3.5"/><path d="M4.5 20c0-4.1 3.4-7 7.5-7s7.5 2.9 7.5 7"/></svg>
                Formateurs
            </button>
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

        <header class="sticky top-0 z-20 bg-stone-100/90 backdrop-blur border-b border-black/10 px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <button id="menuBtn" class="lg:hidden text-emerald-950">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <div>
                    <div class="font-['IBM_Plex_Mono'] text-[11px] tracking-[0.18em] uppercase text-amber-600" id="pageEyebrow">Tableau de bord</div>
                    <h1 class="font-['Fraunces'] text-xl font-semibold text-emerald-950" id="pageTitle">Vue d'ensemble</h1>
                </div>
            </div>
        </header>

        <main class="flex-1 p-5 lg:p-8">

            <!-- ============ VUE D'ENSEMBLE ============ -->
            <section id="view-overview" class="view-section flex flex-col gap-6">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4" id="statCards"></div>

                <div class="grid lg:grid-cols-2 gap-4">
                    <div class="bg-white border border-black/10 rounded-2xl p-6">
                        <h3 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4">Derniers apprenants inscrits</h3>
                        <div id="recentApprenants" class="flex flex-col divide-y divide-black/5"></div>
                    </div>
                    <div class="bg-white border border-black/10 rounded-2xl p-6">
                        <h3 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4">Formations les plus suivies</h3>
                        <div id="topFormations" class="flex flex-col divide-y divide-black/5"></div>
                    </div>
                </div>
            </section>

            <!-- ============ APPRENANTS ============ -->
            <section id="view-apprenants" class="view-section hidden flex-col gap-5">
                <div class="flex flex-col lg:flex-row lg:items-center gap-3 lg:justify-between">
                    <div class="flex flex-wrap gap-2">
                        <input id="filterSearch" type="text" placeholder="Rechercher un nom..."
                            class="bg-white border border-black/10 rounded-full px-4 py-2.5 text-sm placeholder:text-stone-400 focus:border-amber-600 outline-none w-full sm:w-56">
                        <select id="filterRegion" class="bg-white border border-black/10 rounded-full px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                            <option value="">Toutes les régions</option>
                        </select>
                        <select id="filterVille" class="bg-white border border-black/10 rounded-full px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                            <option value="">Toutes les villes</option>
                        </select>
                        <select id="filterEcole" class="bg-white border border-black/10 rounded-full px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                            <option value="">Toutes les écoles</option>
                        </select>
                    </div>
                    <button onclick="openApprenantModal()" class="inline-flex items-center justify-center gap-2 font-semibold text-sm px-5 py-2.5 rounded-full bg-amber-600 text-white hover:bg-amber-500 transition-colors duration-300 shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                        Ajouter un apprenant
                    </button>
                </div>

                <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
                    <div id="apprenantsList" class="flex flex-col divide-y divide-black/5"></div>
                    <p id="apprenantsEmpty" class="hidden text-center text-sm text-stone-400 py-10">Aucun apprenant ne correspond à ces filtres.</p>
                </div>
            </section>

            <!-- ============ FORMATIONS & MODULES ============ -->
            <section id="view-formations" class="view-section hidden flex-col gap-6">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <h3 class="font-['Fraunces'] text-lg font-semibold text-emerald-950">Formations</h3>
                    <button onclick="openFormationModal()" class="inline-flex items-center gap-2 font-semibold text-sm px-5 py-2.5 rounded-full bg-amber-600 text-white hover:bg-amber-500 transition-colors duration-300">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                        Ajouter une formation
                    </button>
                </div>
                <div id="formationsList" class="grid md:grid-cols-2 gap-4"></div>

                <div class="flex items-center justify-between flex-wrap gap-3 mt-4">
                    <h3 class="font-['Fraunces'] text-lg font-semibold text-emerald-950">Modules</h3>
                    <button onclick="openModuleModal()" class="inline-flex items-center gap-2 font-semibold text-sm px-5 py-2.5 rounded-full bg-amber-600 text-white hover:bg-amber-500 transition-colors duration-300">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                        Ajouter un module
                    </button>
                </div>
                <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
                    <div id="modulesList" class="flex flex-col divide-y divide-black/5"></div>
                </div>
            </section>

            <!-- ============ FORMATEURS ============ -->
            <section id="view-formateurs" class="view-section hidden flex-col gap-5">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <h3 class="font-['Fraunces'] text-lg font-semibold text-emerald-950">Formateurs</h3>
                    <button onclick="openFormateurModal()" class="inline-flex items-center gap-2 font-semibold text-sm px-5 py-2.5 rounded-full bg-amber-600 text-white hover:bg-amber-500 transition-colors duration-300">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                        Ajouter un formateur
                    </button>
                </div>
                <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
                    <div id="formateursList" class="flex flex-col divide-y divide-black/5"></div>
                </div>
            </section>

        </main>
    </div>

    <!-- ============ MODAL GENERIQUE ============ -->
    <div id="modalOverlay" class="fixed inset-0 bg-emerald-950/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-stone-100 rounded-2xl w-full max-w-md p-6 relative">
            <button onclick="closeModal()" class="absolute top-4 right-4 text-stone-400 hover:text-emerald-950">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <div class="font-['IBM_Plex_Mono'] text-xs tracking-[0.18em] uppercase text-amber-600 mb-2" id="modalEyebrow">Ajout</div>
            <h3 class="font-['Fraunces'] text-2xl font-semibold text-emerald-950 mb-5" id="modalTitle">Titre</h3>
            <form id="modalForm" class="flex flex-col gap-4"></form>
        </div>
    </div>

    <script>
        // ============================================
        // DONNEES FACTICES (à remplacer par des appels PDO/API)
        // ============================================
        let apprenants = [
            { id: 1, nom: 'Lefèvre', prenom: 'Camille', ville: 'Amiens', region: 'Hauts-de-France', ecole: 'CFA Amiens Métropole', formation: 'Excel Niveau 1', date: '2026-06-02' },
            { id: 2, nom: 'Moreau', prenom: 'Thibault', ville: 'Lille', region: 'Hauts-de-France', ecole: 'IUT de Lille', formation: 'Développement Web PHP', date: '2026-06-10' },
            { id: 3, nom: 'Dubois', prenom: 'Anaïs', ville: 'Rouen', region: 'Normandie', ecole: 'Université de Rouen', formation: 'Excel Niveau 1', date: '2026-06-14' },
            { id: 4, nom: 'Petit', prenom: 'Hugo', ville: 'Beauvais', region: 'Hauts-de-France', ecole: 'CFA Amiens Métropole', formation: 'Développement Web PHP', date: '2026-07-01' },
            { id: 5, nom: 'Girard', prenom: 'Léa', ville: 'Reims', region: 'Grand Est', ecole: 'Université de Reims', formation: 'Excel Niveau 1', date: '2026-07-05' },
        ];

        let formateurs = [
            { id: 1, nom: 'Dupont', prenom: 'Jean', email: 'jean@mail.com', specialites: 'Excel, Word, PowerPoint' },
            { id: 2, nom: 'Martin', prenom: 'Marie', email: 'marie@mail.com', specialites: 'HTML, CSS, PHP, JavaScript' },
        ];

        let formations = [
            { id: 1, titre: 'Excel Niveau 1', duree: 14, description: 'Bases du tableur : formules, mise en forme, graphiques.' },
            { id: 2, titre: 'Développement Web PHP', duree: 21, description: 'Introduction au développement web avec PHP et MySQL.' },
        ];

        let modules = [
            { id: 1, titre: 'Formules et fonctions', formationId: 1, duree: 4 },
            { id: 2, titre: 'Mise en forme conditionnelle', formationId: 1, duree: 3 },
            { id: 3, titre: 'Bases de PHP', formationId: 2, duree: 7 },
            { id: 4, titre: 'Connexion à une base de données', formationId: 2, duree: 6 },
        ];

        let nextId = { apprenant: 6, formateur: 3, formation: 3, module: 5 };

        // ============================================
        // NAVIGATION
        // ============================================
        const titles = {
            overview: ['Tableau de bord', "Vue d'ensemble"],
            apprenants: ['Gestion', 'Apprenants'],
            formations: ['Gestion', 'Formations & modules'],
            formateurs: ['Gestion', 'Formateurs'],
        };

        document.querySelectorAll('.nav-link').forEach(btn => {
            btn.addEventListener('click', () => switchView(btn.dataset.view));
        });

        function switchView(view) {
            document.querySelectorAll('.view-section').forEach(s => s.classList.add('hidden'));
            document.getElementById('view-' + view).classList.remove('hidden');
            document.querySelectorAll('.nav-link').forEach(b => b.classList.toggle('active-nav', b.dataset.view === view));
            document.getElementById('pageEyebrow').textContent = titles[view][0];
            document.getElementById('pageTitle').textContent = titles[view][1];
            closeDrawer();
        }

        // Drawer mobile
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        document.getElementById('menuBtn').addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        });
        overlay.addEventListener('click', closeDrawer);
        function closeDrawer() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }

        // ============================================
        // RENDER : VUE D'ENSEMBLE
        // ============================================
        function renderOverview() {
            const stats = [
                { label: 'Apprenants', value: apprenants.length, icon: 'M9 8a3 3 0 100-6 3 3 0 000 6zM2.5 20c0-3.6 2.9-6.2 6.5-6.2' },
                { label: 'Formateurs actifs', value: formateurs.length },
                { label: 'Formations', value: formations.length },
                { label: 'Modules', value: modules.length },
            ];
            document.getElementById('statCards').innerHTML = stats.map(s => `
                <div class="bg-white border border-black/10 rounded-2xl p-5">
                    <div class="font-['Fraunces'] text-3xl text-emerald-950">${s.value}</div>
                    <div class="text-xs text-stone-500 mt-1">${s.label}</div>
                </div>
            `).join('');

            document.getElementById('recentApprenants').innerHTML = [...apprenants]
                .sort((a, b) => b.date.localeCompare(a.date)).slice(0, 5)
                .map(a => `
                    <div class="flex items-center justify-between py-3">
                        <div>
                            <div class="text-sm font-medium text-emerald-950">${a.prenom} ${a.nom}</div>
                            <div class="text-xs text-stone-400">${a.ville} · ${a.formation}</div>
                        </div>
                        <span class="font-['IBM_Plex_Mono'] text-[11px] text-stone-400">${a.date}</span>
                    </div>
                `).join('');

            const counts = {};
            apprenants.forEach(a => counts[a.formation] = (counts[a.formation] || 0) + 1);
            document.getElementById('topFormations').innerHTML = Object.entries(counts)
                .sort((a, b) => b[1] - a[1])
                .map(([titre, n]) => `
                    <div class="flex items-center justify-between py-3">
                        <span class="text-sm font-medium text-emerald-950">${titre}</span>
                        <span class="font-['IBM_Plex_Mono'] text-[11px] bg-amber-600/10 text-amber-700 px-2.5 py-1 rounded-full">${n} apprenant${n > 1 ? 's' : ''}</span>
                    </div>
                `).join('');
        }

        // ============================================
        // RENDER : APPRENANTS + FILTRES
        // ============================================
        function populateFilters() {
            const regions = [...new Set(apprenants.map(a => a.region))].sort();
            const villes = [...new Set(apprenants.map(a => a.ville))].sort();
            const ecoles = [...new Set(apprenants.map(a => a.ecole))].sort();

            fillSelect('filterRegion', regions, 'Toutes les régions');
            fillSelect('filterVille', villes, 'Toutes les villes');
            fillSelect('filterEcole', ecoles, 'Toutes les écoles');
        }

        function fillSelect(id, values, placeholder) {
            const select = document.getElementById(id);
            const current = select.value;
            select.innerHTML = `<option value="">${placeholder}</option>` +
                values.map(v => `<option value="${v}">${v}</option>`).join('');
            select.value = current;
        }

        function renderApprenants() {
            const search = document.getElementById('filterSearch').value.toLowerCase();
            const region = document.getElementById('filterRegion').value;
            const ville = document.getElementById('filterVille').value;
            const ecole = document.getElementById('filterEcole').value;

            const filtered = apprenants.filter(a => {
                const fullName = (a.prenom + ' ' + a.nom).toLowerCase();
                return fullName.includes(search)
                    && (!region || a.region === region)
                    && (!ville || a.ville === ville)
                    && (!ecole || a.ecole === ecole);
            });

            const list = document.getElementById('apprenantsList');
            document.getElementById('apprenantsEmpty').classList.toggle('hidden', filtered.length > 0);

            list.innerHTML = filtered.map(a => `
                <div class="flex items-center justify-between gap-3 px-5 py-4 flex-wrap">
                    <div class="flex items-center gap-3 min-w-[220px]">
                        <div class="w-9 h-9 rounded-full bg-emerald-950/5 flex items-center justify-center font-['Fraunces'] text-sm font-semibold text-emerald-950 shrink-0">
                            ${a.prenom[0]}${a.nom[0]}
                        </div>
                        <div>
                            <div class="text-sm font-medium text-emerald-950">${a.prenom} ${a.nom}</div>
                            <div class="text-xs text-stone-400">${a.formation}</div>
                        </div>
                    </div>
                    <div class="text-xs text-stone-500 flex flex-wrap gap-2">
                        <span class="bg-stone-100 border border-black/5 px-2.5 py-1 rounded-full">${a.ville}</span>
                        <span class="bg-stone-100 border border-black/5 px-2.5 py-1 rounded-full">${a.region}</span>
                        <span class="bg-stone-100 border border-black/5 px-2.5 py-1 rounded-full">${a.ecole}</span>
                    </div>
                    <div class="flex items-center gap-2 ml-auto">
                        <button onclick="deleteApprenant(${a.id})" class="text-stone-400 hover:text-red-600 transition-colors duration-200">
                            <svg class="w-[17px] h-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg>
                        </button>
                    </div>
                </div>
            `).join('');
        }

        ['filterSearch', 'filterRegion', 'filterVille', 'filterEcole'].forEach(id => {
            document.getElementById(id).addEventListener('input', renderApprenants);
        });

        function deleteApprenant(id) {
            if (!confirm('Supprimer cet apprenant ?')) return;
            apprenants = apprenants.filter(a => a.id !== id);
            populateFilters(); renderApprenants(); renderOverview();
        }

        // ============================================
        // RENDER : FORMATIONS & MODULES
        // ============================================
        function renderFormations() {
            document.getElementById('formationsList').innerHTML = formations.map(f => `
                <div class="bg-white border border-black/10 rounded-2xl p-5 flex flex-col gap-2">
                    <div class="flex items-start justify-between">
                        <h4 class="font-['Fraunces'] text-lg font-semibold text-emerald-950">${f.titre}</h4>
                        <button onclick="deleteFormation(${f.id})" class="text-stone-400 hover:text-red-600 transition-colors duration-200 shrink-0">
                            <svg class="w-[17px] h-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg>
                        </button>
                    </div>
                    <p class="text-sm text-stone-500">${f.description}</p>
                    <span class="font-['IBM_Plex_Mono'] text-[11px] text-amber-700 bg-amber-600/10 w-fit px-2.5 py-1 rounded-full mt-1">${f.duree}h · ${modules.filter(m => m.formationId === f.id).length} module(s)</span>
                </div>
            `).join('');
        }

        function renderModules() {
            document.getElementById('modulesList').innerHTML = modules.map(m => {
                const f = formations.find(x => x.id === m.formationId);
                return `
                    <div class="flex items-center justify-between px-5 py-4">
                        <div>
                            <div class="text-sm font-medium text-emerald-950">${m.titre}</div>
                            <div class="text-xs text-stone-400">${f ? f.titre : 'Formation supprimée'} · ${m.duree}h</div>
                        </div>
                        <button onclick="deleteModule(${m.id})" class="text-stone-400 hover:text-red-600 transition-colors duration-200">
                            <svg class="w-[17px] h-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg>
                        </button>
                    </div>
                `;
            }).join('');
        }

        function deleteFormation(id) {
            if (!confirm('Supprimer cette formation ? Les modules liés seront aussi supprimés.')) return;
            formations = formations.filter(f => f.id !== id);
            modules = modules.filter(m => m.formationId !== id);
            renderFormations(); renderModules(); renderOverview();
        }

        function deleteModule(id) {
            if (!confirm('Supprimer ce module ?')) return;
            modules = modules.filter(m => m.id !== id);
            renderModules(); renderFormations(); renderOverview();
        }

        // ============================================
        // RENDER : FORMATEURS
        // ============================================
        function renderFormateurs() {
            document.getElementById('formateursList').innerHTML = formateurs.map(f => `
                <div class="flex items-center justify-between px-5 py-4 flex-wrap gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-emerald-950/5 flex items-center justify-center font-['Fraunces'] text-sm font-semibold text-emerald-950">
                            ${f.prenom[0]}${f.nom[0]}
                        </div>
                        <div>
                            <div class="text-sm font-medium text-emerald-950">${f.prenom} ${f.nom}</div>
                            <div class="text-xs text-stone-400">${f.email}</div>
                        </div>
                    </div>
                    <span class="text-xs text-stone-500 bg-stone-100 border border-black/5 px-2.5 py-1 rounded-full">${f.specialites}</span>
                    <button onclick="deleteFormateur(${f.id})" class="text-stone-400 hover:text-red-600 transition-colors duration-200">
                        <svg class="w-[17px] h-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg>
                    </button>
                </div>
            `).join('');
        }

        function deleteFormateur(id) {
            if (!confirm('Supprimer ce formateur ?')) return;
            formateurs = formateurs.filter(f => f.id !== id);
            renderFormateurs(); renderOverview();
        }

        // ============================================
        // MODALS D'AJOUT
        // ============================================
        const modalOverlay = document.getElementById('modalOverlay');
        const modalForm = document.getElementById('modalForm');

        function closeModal() {
            modalOverlay.classList.add('hidden');
            modalOverlay.classList.remove('flex');
        }

        function openModal(eyebrow, title, fieldsHtml, onSubmit) {
            document.getElementById('modalEyebrow').textContent = eyebrow;
            document.getElementById('modalTitle').textContent = title;
            modalForm.innerHTML = fieldsHtml + `
                <button type="submit" class="mt-2 inline-flex items-center justify-center gap-2 font-semibold text-sm px-6 py-3 rounded-full bg-amber-600 text-white hover:bg-amber-500 transition-colors duration-300">
                    Enregistrer
                </button>`;
            modalForm.onsubmit = (e) => { e.preventDefault(); onSubmit(new FormData(modalForm)); closeModal(); };
            modalOverlay.classList.remove('hidden');
            modalOverlay.classList.add('flex');
        }

        const inputClass = "w-full bg-white border border-black/10 rounded-xl px-4 py-3 text-sm placeholder:text-stone-400 focus:border-amber-600 focus:ring-2 focus:ring-amber-600/15 outline-none transition-all duration-300";

        function openApprenantModal() {
            openModal('Apprenants', 'Ajouter un apprenant', `
                <div class="grid grid-cols-2 gap-3">
                    <input name="prenom" placeholder="Prénom" required class="${inputClass}">
                    <input name="nom" placeholder="Nom" required class="${inputClass}">
                </div>
                <input name="ville" placeholder="Ville" required class="${inputClass}">
                <input name="region" placeholder="Région" required class="${inputClass}">
                <input name="ecole" placeholder="École / établissement" required class="${inputClass}">
                <select name="formation" required class="${inputClass}">
                    <option value="">Formation suivie</option>
                    ${formations.map(f => `<option value="${f.titre}">${f.titre}</option>`).join('')}
                </select>
            `, (data) => {
                apprenants.push({
                    id: nextId.apprenant++,
                    prenom: data.get('prenom'), nom: data.get('nom'),
                    ville: data.get('ville'), region: data.get('region'), ecole: data.get('ecole'),
                    formation: data.get('formation'), date: new Date().toISOString().slice(0, 10)
                });
                populateFilters(); renderApprenants(); renderOverview();
            });
        }

        function openFormateurModal() {
            openModal('Formateurs', 'Ajouter un formateur', `
                <div class="grid grid-cols-2 gap-3">
                    <input name="prenom" placeholder="Prénom" required class="${inputClass}">
                    <input name="nom" placeholder="Nom" required class="${inputClass}">
                </div>
                <input name="email" type="email" placeholder="Email" required class="${inputClass}">
                <input name="specialites" placeholder="Spécialités (ex: Excel, PHP...)" required class="${inputClass}">
            `, (data) => {
                formateurs.push({
                    id: nextId.formateur++,
                    prenom: data.get('prenom'), nom: data.get('nom'),
                    email: data.get('email'), specialites: data.get('specialites')
                });
                renderFormateurs(); renderOverview();
            });
        }

        function openFormationModal() {
            openModal('Formations', 'Ajouter une formation', `
                <input name="titre" placeholder="Titre de la formation" required class="${inputClass}">
                <input name="duree" type="number" min="1" placeholder="Durée (heures)" required class="${inputClass}">
                <textarea name="description" placeholder="Description" rows="3" required class="${inputClass}"></textarea>
            `, (data) => {
                formations.push({
                    id: nextId.formation++,
                    titre: data.get('titre'), duree: Number(data.get('duree')),
                    description: data.get('description')
                });
                renderFormations(); renderOverview();
            });
        }

        function openModuleModal() {
            openModal('Modules', 'Ajouter un module', `
                <input name="titre" placeholder="Titre du module" required class="${inputClass}">
                <select name="formationId" required class="${inputClass}">
                    <option value="">Formation associée</option>
                    ${formations.map(f => `<option value="${f.id}">${f.titre}</option>`).join('')}
                </select>
                <input name="duree" type="number" min="1" placeholder="Durée (heures)" required class="${inputClass}">
            `, (data) => {
                modules.push({
                    id: nextId.module++,
                    titre: data.get('titre'), formationId: Number(data.get('formationId')),
                    duree: Number(data.get('duree'))
                });
                renderModules(); renderFormations(); renderOverview();
            });
        }

        // ============================================
        // INIT
        // ============================================
        populateFilters();
        renderOverview();
        renderApprenants();
        renderFormations();
        renderModules();
        renderFormateurs();
    </script>

    <style>
        .active-nav { background: rgba(255,255,255,0.08); color: #fff; }
        .nav-link { color: rgba(255,255,255,0.65); }
        .nav-link:hover { background: rgba(255,255,255,0.05); color: #fff; }
    </style>
</body>

</html>