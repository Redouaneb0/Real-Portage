<?php
require __DIR__ . '/../back/config/database.php';
require __DIR__ . '/../back/config/auth.php';

if (estConnecte()) {
    // Redirection selon le rôle réel, pas toujours vers admin/dashboard
    redirigerVers(estAdmin() ? 'admin/dashboard' : 'formateur/dashboard');
}

$erreur = '';
$emailValeur = '';

const MAX_TENTATIVES = 5;
const FENETRE_MINUTES = 15;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailValeur = trim($_POST['email'] ?? '');
    $password    = $_POST['password'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';

    // ============================================
    // ANTI FORCE BRUTE : compte les échecs récents pour cet email
    // ============================================
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM login_attempts
         WHERE email = ? AND created_at > (NOW() - INTERVAL ? MINUTE)"
    );
    $stmt->execute([$emailValeur, FENETRE_MINUTES]);
    $nbEchecsRecents = (int) $stmt->fetchColumn();

    if ($nbEchecsRecents >= MAX_TENTATIVES) {
        $erreur = "Trop de tentatives échouées pour cet email. Merci de réessayer d'ici 15 minutes.";
    } else {
        $stmt = $pdo->prepare('SELECT id, email, password, role, is_active FROM users WHERE email = ?');
        $stmt->execute([$emailValeur]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            // Échec : on enregistre la tentative avant d'afficher l'erreur
            $stmt = $pdo->prepare("INSERT INTO login_attempts (email, ip_address) VALUES (?, ?)");
            $stmt->execute([$emailValeur, $ip]);
            $erreur = "Adresse email ou mot de passe incorrect.";
        } elseif (!$user['is_active']) {
            $erreur = "Ce compte est désactivé. Contactez-nous pour plus d'informations.";
        } else {
            // Connexion réussie : on efface l'historique des échecs pour cet email
            $stmt = $pdo->prepare("DELETE FROM login_attempts WHERE email = ?");
            $stmt->execute([$emailValeur]);

            // ============================================
            // RÉGÉNÉRATION DE L'ID DE SESSION
            // Empêche la fixation de session : un identifiant de session connu
            // AVANT la connexion devient invalide après.
            // ============================================
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['role']    = $user['role'];

            if ($user['role'] === 'admin') {
                redirigerVers('admin/dashboard');
            } else {
                redirigerVers('formateur/dashboard');
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Real Portage</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300..700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-stone-100 text-stone-900 antialiased font-['Inter'] selection:bg-amber-400 selection:text-emerald-950">

    <div class="min-h-screen lg:grid lg:grid-cols-2">
        <!-- ============ HERO GAUCHE ============ -->
        <div class="relative hidden lg:flex flex-col justify-between bg-blue-950 text-stone-100 p-12 overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(60%_50%_at_80%_0%,rgba(16,185,129,0.25),transparent_60%)] pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(40%_40%_at_10%_100%,rgba(217,119,6,0.18),transparent_60%)] pointer-events-none"></div>
            <a href="?page=home" class="relative z-10 flex items-center gap-2 font-['Fraunces'] font-semibold text-xl text-white">
                <img src="asset/images/Logo Real-Portage.png" alt="Accueil Real Portage" class="w-16 h-16">
                Real Portage
            </a>
            <div class="relative z-10 max-w-[460px]">
                <div class="flex items-center gap-2 font-['IBM_Plex_Mono'] text-xs tracking-[0.18em] uppercase text-amber-400 mb-5">
                    <span class="w-[7px] h-[7px] rounded-full bg-amber-600 shadow-[0_0_0_4px_rgba(217,119,6,0.25)]"></span>
                    Espace consultant
                </div>
                <h1 class="font-['Fraunces'] text-4xl font-semibold text-white leading-[1.1] mb-5">
                    Bon retour<br> parmi nous.
                </h1>
                <p class="text-base leading-relaxed text-stone-100/75">
                    Accédez à vos missions, vos bulletins de salaire et votre espace de gestion en toute simplicité.
                </p>
            </div>
            <div class="relative z-10 bg-white/[0.06] border border-white/[0.14] rounded-2xl p-7 max-w-[460px] backdrop-blur-sm">
                <p class="font-['Fraunces'] text-base font-light leading-relaxed mb-4">"Real Portage est ma société de portage depuis plus de dix ans. La relation de confiance avec leur équipe ne s'est jamais démentie."</p>
                <div class="font-['IBM_Plex_Mono'] text-xs text-stone-100/60">Consultant en portage depuis plus de 10 ans</div>
            </div>
        </div>

        <!-- ============ FORMULAIRE DROITE ============ -->
        <div class="flex flex-col justify-center items-center px-6 py-16 bg-stone-100">
            <div class="w-full max-w-[420px]">
                <!-- logo visible uniquement sur mobile -->
                <a href="?page=home" class="lg:hidden flex items-center justify-center gap-2 font-['Fraunces'] font-semibold text-lg text-emerald-950 mb-10">
                    <img src="asset/images/Logo Real-Portage.png" alt="Acceuil Real Portage" class="w-9 h-9">
                    Real Portage
                </a>
                <div class="font-['IBM_Plex_Mono'] text-xs tracking-[0.18em] uppercase text-amber-600 mb-3">Connexion</div>
                <h2 class="font-['Fraunces'] text-3xl font-semibold text-emerald-950 mb-2">Accédez à votre espace</h2>
                <p class="text-stone-500 text-sm mb-9">Entrez vos identifiants pour continuer.</p>
                <form id="loginForm" method="post" action="?page=login" class="flex flex-col gap-5">
                    <?php if ($erreur): ?>
                        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-600">
                            <?= htmlspecialchars($erreur) ?>
                        </div>
                    <?php endif; ?>
                    <div>
                        <label for="email" class="block text-sm font-medium text-emerald-950 mb-1.5">Adresse email</label>
                        <input type="email" id="email" name="email" placeholder="vous@exemple.fr" required
                            value="<?= htmlspecialchars($emailValeur) ?>"
                            class="w-full bg-white border border-black/10 rounded-xl px-4 py-3.5 text-sm text-stone-900 placeholder:text-stone-400 focus:border-amber-600 focus:ring-2 focus:ring-amber-600/15 outline-none transition-all duration-300">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-emerald-950 mb-1.5">Mot de passe</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" placeholder="••••••••" required
                                class="w-full bg-white border border-black/10 rounded-xl px-4 py-3.5 pr-12 text-sm text-stone-900 placeholder:text-stone-400 focus:border-amber-600 focus:ring-2 focus:ring-amber-600/15 outline-none transition-all duration-300">
                            <button type="button" id="togglePassword" aria-label="Afficher le mot de passe" class="absolute inset-y-0 right-0 px-4 flex items-center text-stone-400 hover:text-emerald-950 transition-colors duration-300">
                                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="flex justify-end -mt-1">
                        <a href="?page=password" class="text-sm text-amber-600 hover:text-amber-700 font-medium transition-colors duration-300">Mot de passe oublié ?</a>
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 font-semibold text-sm px-6 py-3.5 rounded-full bg-emerald-950 text-stone-100 hover:bg-emerald-900 hover:-translate-y-0.5 hover:shadow-xl transition-all duration-300">
                        Se connecter
                    </button>
                </form>
                <p class="text-center text-sm text-stone-500 mt-8">
                    Pas encore de compte ?
                    <a href="?page=register" class="text-amber-600 hover:text-amber-700 font-semibold transition-colors duration-300">Créer un compte</a>
                </p>
            </div>
        </div>
    </div>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        togglePassword.addEventListener('click', () => {
            const isHidden = password.type === 'password';
            password.type = isHidden ? 'text' : 'password';
        });
    </script>
</body>
</html>