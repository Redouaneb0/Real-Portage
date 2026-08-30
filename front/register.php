<?php
require __DIR__ . '/../back/config/database.php';
require __DIR__ . '/../back/config/auth.php';
require __DIR__ . '/../back/config/validations.php';

// Déjà connecté ? Direction vers le dashboard suivant le rôle.
if (estConnecte()) {
    if (($_SESSION['role'] ?? null) === 'admin') {
        redirigerVers('admin/dashboard');
    } else {
        redirigerVers('formateur/dashboard');
    }
}

$erreurs = [];
$valeurs = ['prenom' => '', 'nom' => '', 'naissance' => '', 'telephone' => '', 'email' => ''];

const NAISSANCE_ANNEE_MIN = 1950;
const NAISSANCE_ANNEE_MAX = 2008;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs['prenom']    = trim($_POST['prenom'] ?? '');
    $valeurs['nom']       = trim($_POST['nom'] ?? '');
    $valeurs['naissance'] = trim($_POST['naissance'] ?? '');
    $valeurs['telephone'] = trim($_POST['telephone'] ?? '');
    $valeurs['email']     = trim($_POST['email'] ?? '');
    $password             = $_POST['password'] ?? '';
    $password2            = $_POST['password2'] ?? '';
    $terms                = isset($_POST['terms']);

    if ($valeurs['prenom'] === '' || $valeurs['nom'] === '') {
        $erreurs[] = "Merci de renseigner votre prénom et votre nom.";
    } else {
        if (!nomValide($valeurs['prenom'])) {
            $erreurs[] = messageNomValide('Le prénom');
        }
        if (!nomValide($valeurs['nom'])) {
            $erreurs[] = messageNomValide('Le nom');
        }
    }

    if ($valeurs['naissance'] === '') {
        $erreurs[] = "Merci de renseigner votre date de naissance.";
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $valeurs['naissance'])) {
        $erreurs[] = "La date de naissance n'est pas valide.";
    } else {
        $anneeNaissance = (int) substr($valeurs['naissance'], 0, 4);
        if ($anneeNaissance < NAISSANCE_ANNEE_MIN || $anneeNaissance > NAISSANCE_ANNEE_MAX) {
            $erreurs[] = "La date de naissance doit être comprise entre " . NAISSANCE_ANNEE_MIN . " et " . NAISSANCE_ANNEE_MAX . ".";
        }
    }

    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Adresse email invalide.";
    }
    if ($valeurs['telephone'] !== '' && !telephoneValide($valeurs['telephone'])) {
        $erreurs[] = "Le numéro de téléphone n'est pas valide (format attendu : 06 12 34 56 78).";
    }
    if (!motDePasseRobuste($password)) {
        $erreurs[] = messageMotDePasseRobuste();
    }
    if ($password !== $password2) {
        $erreurs[] = "Les mots de passe ne correspondent pas.";
    }
    if (!$terms) {
        $erreurs[] = "Vous devez accepter les conditions générales.";
    }

    if (empty($erreurs)) {
        // Email déjà utilisé ?
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$valeurs['email']]);
        if ($stmt->fetch()) {
            $erreurs[] = "Un compte existe déjà avec cette adresse email.";
        }
    }

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();

            $telephoneNormalise = $valeurs['telephone'] !== '' ? normaliserTelephone($valeurs['telephone']) : '';
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO users (email, password, role) VALUES (?, ?, ?)'
            );
            $stmt->execute([$valeurs['email'], $hash, 'formateur']);
            $userId = $pdo->lastInsertId();

            $stmt = $pdo->prepare(
                'INSERT INTO profils (user_id, nom, prenom, date_naissance, telephone)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $userId,
                $valeurs['nom'],
                $valeurs['prenom'],
                $valeurs['naissance'],
                $telephoneNormalise,
            ]);

            $pdo->commit();

            // Connexion automatique après inscription
            session_regenerate_id(true);
            $_SESSION['user_id'] = $userId;
            $_SESSION['email']   = $valeurs['email'];
            $_SESSION['role']    = 'formateur';

            redirigerVers('formateur/dashboard');
        } catch (PDOException $e) {
            $pdo->rollBack();
            $erreurs[] = "Une erreur est survenue, merci de réessayer.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte — Real Portage</title>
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
                <img src="asset/images/Logo Real-Portage.png" alt="Logo Real Portage" class="w-16 h-16">
                Real Portage
            </a>
            <div class="relative z-10 max-w-[460px]">
                <div class="flex items-center gap-2 font-['IBM_Plex_Mono'] text-xs tracking-[0.18em] uppercase text-amber-400 mb-5">
                    <span class="w-[7px] h-[7px] rounded-full bg-amber-600 shadow-[0_0_0_4px_rgba(217,119,6,0.25)]"></span>
                    Portage salarial · Picardie depuis 1995
                </div>
                <h1 class="font-['Fraunces'] text-4xl font-semibold text-white leading-[1.1] mb-5">
                    Rejoignez<br> Real Portage.
                </h1>
                <p class="text-base leading-relaxed text-stone-100/75">
                    Créez votre espace consultant : gardez la liberté de vos missions, avec la sécurité du statut salarié.
                </p>
            </div>
            <div class="relative z-10 grid grid-cols-3 gap-4 max-w-[460px]">
                <div class="bg-white/[0.06] border border-white/[0.14] rounded-xl p-4">
                    <div class="font-['Fraunces'] text-2xl text-white">30</div>
                    <div class="text-[11px] text-stone-100/60 mt-1">ans d'expérience</div>
                </div>
                <div class="bg-white/[0.06] border border-white/[0.14] rounded-xl p-4">
                    <div class="font-['Fraunces'] text-2xl text-white">100%</div>
                    <div class="text-[11px] text-stone-100/60 mt-1">de votre activité</div>
                </div>
                <div class="bg-white/[0.06] border border-white/[0.14] rounded-xl p-4">
                    <div class="font-['Fraunces'] text-2xl text-white">750+</div>
                    <div class="text-[11px] text-stone-100/60 mt-1">métiers éligibles</div>
                </div>
            </div>
        </div>

        <!-- ============ FORMULAIRE DROITE ============ -->
        <div class="flex flex-col justify-center items-center px-6 py-16 bg-stone-100">
            <div class="w-full max-w-[460px]">
                <!-- logo visible uniquement sur mobile -->
                <a href="?page=home" class="lg:hidden flex items-center justify-center gap-2 font-['Fraunces'] font-semibold text-lg text-emerald-950 mb-10">
                    <img src="asset/images/Logo Real-Portage.png" alt="Accueil Real Portage" class="w-10 h-10">
                    Real Portage
                </a>
                <div class="font-['IBM_Plex_Mono'] text-xs tracking-[0.18em] uppercase text-amber-600 mb-3">Inscription</div>
                <h2 class="font-['Fraunces'] text-3xl font-semibold text-emerald-950 mb-2">Créez votre compte</h2>
                <p class="text-stone-500 text-sm mb-8">Quelques informations pour démarrer votre dossier.</p>
                <form id="registerForm" method="post" action="?page=register" class="flex flex-col gap-5">
                    <?php if (!empty($erreurs)): ?>
                        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-600">
                            <ul class="list-disc list-inside space-y-0.5">
                                <?php foreach ($erreurs as $erreur): ?>
                                    <li><?= htmlspecialchars($erreur) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="prenom" class="block text-sm font-medium text-emerald-950 mb-1.5">Prénom</label>
                            <input type="text" id="prenom" name="prenom" placeholder="Camille" required
                                pattern="[A-Za-zÀ-ÖØ-öø-ÿ' -]{2,}" title="Lettres uniquement, 2 caractères minimum"
                                value="<?= htmlspecialchars($valeurs['prenom']) ?>"
                                class="w-full bg-white border border-black/10 rounded-xl px-4 py-3.5 text-sm text-stone-900 placeholder:text-stone-400 focus:border-amber-600 focus:ring-2 focus:ring-amber-600/15 outline-none transition-all duration-300">
                        </div>
                        <div>
                            <label for="nom" class="block text-sm font-medium text-emerald-950 mb-1.5">Nom</label>
                            <input type="text" id="nom" name="nom" placeholder="Dupont" required
                                pattern="[A-Za-zÀ-ÖØ-öø-ÿ' -]{2,}" title="Lettres uniquement, 2 caractères minimum"
                                value="<?= htmlspecialchars($valeurs['nom']) ?>"
                                class="w-full bg-white border border-black/10 rounded-xl px-4 py-3.5 text-sm text-stone-900 placeholder:text-stone-400 focus:border-amber-600 focus:ring-2 focus:ring-amber-600/15 outline-none transition-all duration-300">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="naissance" class="block text-sm font-medium text-emerald-950 mb-1.5">Date de naissance</label>
                            <input type="date" id="naissance" name="naissance" required
                                min="<?= NAISSANCE_ANNEE_MIN ?>-01-01" max="<?= NAISSANCE_ANNEE_MAX ?>-12-31"
                                value="<?= htmlspecialchars($valeurs['naissance']) ?>"
                                class="w-full bg-white border border-black/10 rounded-xl px-4 py-3.5 text-sm text-stone-900 focus:border-amber-600 focus:ring-2 focus:ring-amber-600/15 outline-none transition-all duration-300">
                        </div>
                        <div>
                            <label for="telephone" class="block text-sm font-medium text-emerald-950 mb-1.5">Téléphone</label>
                            <input type="tel" id="telephone" name="telephone" placeholder="06 12 34 56 78" required
                                pattern="^(?:(?:\+33|0)\s?[1-9](?:[\s.-]?\d{2}){4})$"
                                title="Format attendu : 06 12 34 56 78"
                                value="<?= htmlspecialchars($valeurs['telephone']) ?>"
                                class="w-full bg-white border border-black/10 rounded-xl px-4 py-3.5 text-sm text-stone-900 placeholder:text-stone-400 focus:border-amber-600 focus:ring-2 focus:ring-amber-600/15 outline-none transition-all duration-300">
                        </div>
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-emerald-950 mb-1.5">Adresse email</label>
                        <input type="email" id="email" name="email" placeholder="vous@exemple.fr" required
                            value="<?= htmlspecialchars($valeurs['email']) ?>"
                            class="w-full bg-white border border-black/10 rounded-xl px-4 py-3.5 text-sm text-stone-900 placeholder:text-stone-400 focus:border-amber-600 focus:ring-2 focus:ring-amber-600/15 outline-none transition-all duration-300">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-sm font-medium text-emerald-950 mb-1.5">Mot de passe</label>
                            <div class="relative">
                                <input type="password" id="password" name="password" placeholder="••••••••" required minlength="8"
                                    pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$"
                                    title="8 caractères min., avec majuscule, minuscule et chiffre"
                                    class="w-full bg-white border border-black/10 rounded-xl px-4 py-3.5 pr-11 text-sm text-stone-900 placeholder:text-stone-400 focus:border-amber-600 focus:ring-2 focus:ring-amber-600/15 outline-none transition-all duration-300">
                                <button type="button" id="togglePassword" aria-label="Afficher le mot de passe" class="absolute inset-y-0 right-0 px-3.5 flex items-center text-stone-400 hover:text-emerald-950 transition-colors duration-300">
                                    <svg class="w-[16px] h-[16px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div>

                            <label for="password2" class="block text-sm font-medium text-emerald-950 mb-1.5">Confirmer</label>
                            <div class="relative">
                                <input type="password" id="password2" name="password2" placeholder="••••••••" required minlength="8"
                                    class="w-full bg-white border border-black/10 rounded-xl px-4 py-3.5 pr-11 text-sm text-stone-900 placeholder:text-stone-400 focus:border-amber-600 focus:ring-2 focus:ring-amber-600/15 outline-none transition-all duration-300">
                                <button type="button" id="togglePassword2" aria-label="Afficher le mot de passe" class="absolute inset-y-0 right-0 px-3.5 flex items-center text-stone-400 hover:text-emerald-950 transition-colors duration-300">
                                    <svg class="w-[16px] h-[16px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <p class="text-xs text-stone-400 -mt-3">8 caractères min., avec majuscule, minuscule et chiffre.</p>
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" id="terms" name="terms" required class="mt-0.5 w-4 h-4 rounded border-black/20 text-amber-600 focus:ring-amber-600/30">
                        <span class="text-sm text-stone-500 leading-relaxed">J'accepte les <a href="#" class="text-amber-600 hover:text-amber-700 font-medium">conditions générales</a> et la <a href="#" class="text-amber-600 hover:text-amber-700 font-medium">politique de confidentialité</a>.</span>
                    </label>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 font-semibold text-sm px-6 py-3.5 rounded-full bg-amber-600 text-white hover:bg-amber-500 hover:-translate-y-0.5 hover:shadow-xl transition-all duration-300">
                        Créer mon compte
                    </button>
                </form>
                <p class="text-center text-sm text-stone-500 mt-8">
                    Déjà un compte ?
                    <a href="?page=login" class="text-amber-600 hover:text-amber-700 font-semibold transition-colors duration-300">Se connecter</a>
                </p>
            </div>
        </div>
    </div>
    <script>
        function setupToggle(buttonId, inputId) {
            const btn = document.getElementById(buttonId);
            const input = document.getElementById(inputId);
            btn.addEventListener('click', () => {
                input.type = input.type === 'password' ? 'text' : 'password';
            });
        }
        setupToggle('togglePassword', 'password');
        setupToggle('togglePassword2', 'password2');
    </script>
</body>
</html>