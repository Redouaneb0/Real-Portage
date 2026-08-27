<?php
// front/formateur/documents.php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';
require_once __DIR__ . '/../../back/config/upload.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('formateur');

$userId = $_SESSION['user_id'];
$erreur = '';
$succes = '';

$typesLabels = [
    'bulletin_paie' => 'Bulletin de paie',
    'ordonnance' => 'Ordonnance',
    'cv' => 'CV',
    'attestation' => 'Attestation',
    'autre' => 'Autre document',
];
// Un formateur ne peut déposer que certains types (jamais "bulletin_paie", réservé à l'admin)
$typesAutorisesFormateur = ['ordonnance', 'cv', 'attestation', 'autre'];

// ============================================
// UPLOAD D'UN DOCUMENT PAR LE FORMATEUR
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? 'autre';
    $titre = trim($_POST['titre'] ?? '');

    if (!in_array($type, $typesAutorisesFormateur, true)) {
        $erreur = "Type de document non autorisé.";
    } elseif (empty($titre)) {
        $erreur = "Merci de donner un titre au document.";
    } else {
        $resultat = traiterUpload(
            $_FILES['document'] ?? [],
            ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'],
            5, // 5 Mo max
            __DIR__ . '/../../back/uploads/documents'
        );

        if (!$resultat['success']) {
            $erreur = $resultat['erreur'];
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO documents (formateur_id, depose_par, type, titre, nom_fichier, nom_original)
                 VALUES (?, 'formateur', ?, ?, ?, ?)"
            );
            $stmt->execute([$userId, $type, $titre, $resultat['nom_fichier'], $resultat['nom_original']]);
            $succes = "Document envoyé avec succès.";
        }
    }
}

// ============================================
// LISTE DES DOCUMENTS (déposés par l'admin OU par le formateur lui-même)
// ============================================
$stmt = $pdo->prepare("SELECT * FROM documents WHERE formateur_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$documents = $stmt->fetchAll();

$moisNoms = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];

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
    <title>Mes documents — Real Portage</title>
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
            <a href="index.php?page=formateur/ressources" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-100/65 hover:bg-white/5 hover:text-white transition-colors duration-200">Ressources pédagogiques</a>
            <a href="index.php?page=formateur/documents" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium bg-white/10 text-white transition-colors duration-200">Mes documents</a>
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
                <h1 class="font-['Fraunces'] text-xl font-semibold text-emerald-950">Mes documents</h1>
            </div>
        </header>

        <main class="flex-1 p-5 lg:p-8">
            <?php if ($succes): ?>
                <p class="bg-emerald-950/5 text-emerald-800 text-sm px-4 py-3 rounded-xl mb-5"><?= htmlspecialchars($succes) ?></p>
            <?php endif; ?>
            <?php if ($erreur): ?>
                <p class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-xl mb-5"><?= htmlspecialchars($erreur) ?></p>
            <?php endif; ?>

            <!-- ============ FORMULAIRE D'UPLOAD ============ -->
            <div class="bg-white border border-black/10 rounded-2xl p-6 mb-6">
                <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4">Déposer un document</h2>
                <form method="POST" enctype="multipart/form-data" action="index.php?page=formateur/documents" class="grid sm:grid-cols-3 gap-4">
                    <select name="type" required class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                        <?php foreach ($typesAutorisesFormateur as $t): ?>
                            <option value="<?= $t ?>"><?= $typesLabels[$t] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" name="titre" placeholder="Titre du document" required
                        class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
                    <input type="file" name="document" required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                        class="bg-stone-50 border border-black/10 rounded-xl px-3 py-2 text-sm outline-none focus:border-amber-600">
                    <button type="submit" class="sm:col-span-3 bg-amber-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-amber-500 w-fit">
                        Envoyer le document
                    </button>
                    <p class="sm:col-span-3 text-xs text-stone-400 -mt-2">Formats acceptés : PDF, JPG, PNG, DOC, DOCX — 5 Mo maximum.</p>
                </form>
            </div>

            <!-- ============ LISTE DES DOCUMENTS ============ -->
            <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
                <?php if (empty($documents)): ?>
                    <p class="text-center text-sm text-stone-400 py-10">Aucun document pour le moment.</p>
                <?php else: ?>
                    <div class="flex flex-col divide-y divide-black/5">
                        <?php foreach ($documents as $d): ?>
                            <div class="flex items-center justify-between px-5 py-4 flex-wrap gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-stone-100 flex items-center justify-center text-stone-400 shrink-0">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/></svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-emerald-950">
                                            <?= htmlspecialchars($d['titre']) ?>
                                            <?php if ($d['type'] === 'bulletin_paie' && $d['mois'] && $d['annee']): ?>
                                                <span class="text-stone-400 font-normal">— <?= $moisNoms[(int) $d['mois']] ?> <?= $d['annee'] ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-xs text-stone-400">
                                            <?= $typesLabels[$d['type']] ?? $d['type'] ?> ·
                                            déposé par <?= $d['depose_par'] === 'admin' ? "l'administrateur" : 'vous' ?> ·
                                            <?= date('d/m/Y', strtotime($d['created_at'])) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <a href="index.php?page=document-fichier&id=<?= $d['id'] ?>&action=view" target="_blank"
                                       class="text-sm text-stone-500 hover:text-emerald-950 font-medium">Aperçu</a>
                                    <a href="index.php?page=document-fichier&id=<?= $d['id'] ?>&action=download"
                                       class="text-sm text-amber-600 hover:text-amber-700 font-medium">Télécharger</a>
                                </div>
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