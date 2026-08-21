<?php
// front/formateur/profil.php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('formateur');

$userId = $_SESSION['user_id']; // jamais depuis $_GET : impossible de consulter/modifier un autre profil

$erreur = '';
$succes = '';

// ============================================
// MODIFICATION DU PROFIL
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $specialites = trim($_POST['specialites'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $diplomes = trim($_POST['diplomes'] ?? '');
    $experience = trim($_POST['experience'] ?? '');

    if (empty($nom) || empty($prenom)) {
        $erreur = "Le nom et le prénom sont obligatoires.";
    } else {
        $stmt = $pdo->prepare(
            "UPDATE profils SET nom=?, prenom=?, telephone=?, specialites=?, bio=?, diplomes=?, experience=? WHERE user_id=?"
        );
        $stmt->execute([$nom, $prenom, $telephone, $specialites, $bio, $diplomes, $experience, $userId]);
        $succes = "Profil mis à jour avec succès.";
    }
}

// ============================================
// RÉCUPÉRATION DES INFOS ACTUELLES (toujours après un éventuel update, pour réafficher à jour)
// ============================================
$stmt = $pdo->prepare(
    "SELECT u.email, p.nom, p.prenom, p.telephone, p.specialites, p.bio, p.diplomes, p.experience
     FROM users u LEFT JOIN profils p ON p.user_id = u.id
     WHERE u.id = ?"
);
$stmt->execute([$userId]);
$profil = $stmt->fetch();

$nomAffiche = trim(($profil['prenom'] ?? '') . ' ' . ($profil['nom'] ?? ''));
if ($nomAffiche === '') {
    $nomAffiche = $profil['email'] ?? 'Utilisateur';
}
$initiale = mb_strtoupper(mb_substr($nomAffiche, 0, 1));
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil — Real Portage</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300..700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.15); border-radius: 8px; }
        .active-nav { background: rgba(255,255,255,0.08); color: #fff; }
        .nav-link { color: rgba(255,255,255,0.65); }
        .nav-link:hover { background: rgba(255,255,255,0.05); color: #fff; }
        .nav-soon { color: rgba(255,255,255,0.3); cursor: default; }
    </style>
</head>

<body class="bg-stone-100 text-stone-900 antialiased font-['Inter'] selection:bg-amber-400 selection:text-emerald-950">

    <div id="overlay" class="fixed inset-0 bg-emerald-950/40 z-30 hidden lg:hidden"></div>

    <!-- ============ SIDEBAR ============ -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 w-72 bg-blue-950 text-stone-100 z-40 flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-300">

        <div class="flex items-center gap-2 px-6 h-20 border-b border-white/10 shrink-0">
            <a href="index.php?page=home"><img src="asset/images/Logo Real-Portage.png" alt="Real Portage" class="w-9 h-9"></a>
            <div>
                <div class="font-['Fraunces'] font-semibold text-white leading-none">Real Portage</div>
                <div class="font-['IBM_Plex_Mono'] text-[10px] tracking-[0.18em] uppercase text-amber-400 mt-1">Espace formateur</div>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 flex flex-col gap-1">
            <a href="index.php?page=formateur/dashboard" class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors duration-200">
                <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
                Vue d'ensemble
            </a>

            <div class="nav-soon flex items-center justify-between gap-3 px-4 py-3 rounded-xl text-sm font-medium">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 19.5A2.5 2.5 0 016.5 17H20V4H6.5A2.5 2.5 0 004 6.5v13zM8 8h8M8 12h8M8 16h5"/></svg>
                    Ressources pédagogiques
                </span>
                <span class="font-['IBM_Plex_Mono'] text-[9px] tracking-wider uppercase bg-white/10 px-2 py-0.5 rounded-full">Bientôt</span>
            </div>

            <div class="nav-soon flex items-center justify-between gap-3 px-4 py-3 rounded-xl text-sm font-medium">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/></svg>
                    Mes documents
                </span>
                <span class="font-['IBM_Plex_Mono'] text-[9px] tracking-wider uppercase bg-white/10 px-2 py-0.5 rounded-full">Bientôt</span>
            </div>
        </nav>

        <a href="index.php?page=formateur/profil" class="px-6 py-5 border-t border-white/10 shrink-0 bg-white/5">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-amber-600 flex items-center justify-center font-['Fraunces'] text-sm font-semibold text-white"><?= htmlspecialchars($initiale) ?></div>
                <div class="text-sm">
                    <div class="font-medium text-white leading-none"><?= htmlspecialchars($nomAffiche) ?></div>
                    <div class="text-stone-100/50 text-xs mt-1"><?= htmlspecialchars($profil['email'] ?? '') ?></div>
                </div>
            </div>
        </a>
    </aside>

    <!-- ============ CONTENU ============ -->
    <div class="lg:ml-72 min-h-screen flex flex-col">

        <header class="sticky top-0 z-20 bg-stone-100/90 backdrop-blur border-b border-black/10 px-6 h-20 flex items-center gap-4">
            <button id="menuBtn" class="lg:hidden text-emerald-950">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <div>
                <div class="font-['IBM_Plex_Mono'] text-[11px] tracking-[0.18em] uppercase text-amber-600">Mon espace</div>
                <h1 class="font-['Fraunces'] text-xl font-semibold text-emerald-950">Mon profil</h1>
            </div>
        </header>

        <main class="flex-1 p-5 lg:p-8">
            <div class="max-w-2xl">

                <?php if ($succes): ?>
                    <p class="bg-emerald-950/5 text-emerald-800 text-sm px-4 py-3 rounded-xl mb-5"><?= htmlspecialchars($succes) ?></p>
                <?php endif; ?>
                <?php if ($erreur): ?>
                    <p class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-xl mb-5"><?= htmlspecialchars($erreur) ?></p>
                <?php endif; ?>

                <div class="bg-white border border-black/10 rounded-2xl p-6">
                    <div class="mb-5">
                        <label class="block text-xs text-stone-500 mb-1">Adresse email</label>
                        <div class="text-sm text-emerald-950 font-medium"><?= htmlspecialchars($profil['email'] ?? '') ?></div>
                        <p class="text-xs text-stone-400 mt-1">L'email ne peut pas être modifié ici. Contactez l'administrateur si besoin.</p>
                    </div>

                    <form method="POST" action="index.php?page=formateur/profil" class="grid sm:grid-cols-2 gap-4">
                        <input type="text" name="nom" placeholder="Nom" required
                            value="<?= htmlspecialchars($profil['nom'] ?? '') ?>"
                            class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                        <input type="text" name="prenom" placeholder="Prénom" required
                            value="<?= htmlspecialchars($profil['prenom'] ?? '') ?>"
                            class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                        <input type="tel" name="telephone" placeholder="Téléphone"
                            value="<?= htmlspecialchars($profil['telephone'] ?? '') ?>"
                            class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                        <input type="text" name="specialites" placeholder="Spécialités (ex: Excel, PHP...)"
                            value="<?= htmlspecialchars($profil['specialites'] ?? '') ?>"
                            class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">

                        <textarea name="bio" placeholder="Présentation courte" rows="3"
                            class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600"><?= htmlspecialchars($profil['bio'] ?? '') ?></textarea>

                        <textarea name="diplomes" placeholder="Diplômes" rows="2"
                            class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600"><?= htmlspecialchars($profil['diplomes'] ?? '') ?></textarea>

                        <textarea name="experience" placeholder="Expérience" rows="2"
                            class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600"><?= htmlspecialchars($profil['experience'] ?? '') ?></textarea>

                        <button type="submit" class="sm:col-span-2 bg-amber-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-amber-500 w-fit">
                            Enregistrer les modifications
                        </button>
                    </form>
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