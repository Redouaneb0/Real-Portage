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

$typesLabels = ['bulletin_paie' => 'Bulletin de paie', 'ordonnance' => 'Ordonnance', 'cv' => 'CV', 'attestation' => 'Attestation', 'autre' => 'Autre document'];
$typesAutorisesFormateur = ['ordonnance', 'cv', 'attestation', 'autre'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf();

    $type = $_POST['type'] ?? 'autre';
    $titre = trim($_POST['titre'] ?? '');

    if (!in_array($type, $typesAutorisesFormateur, true)) {
        $erreur = "Type de document non autorisé.";
    } elseif (empty($titre)) {
        $erreur = "Merci de donner un titre au document.";
    } else {
        $resultat = traiterUpload($_FILES['document'] ?? [], ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'], 5, __DIR__ . '/../../back/uploads/documents');
        if (!$resultat['success']) {
            $erreur = $resultat['erreur'];
        } else {
            $stmt = $pdo->prepare("INSERT INTO documents (formateur_id, depose_par, type, titre, nom_fichier, nom_original) VALUES (?, 'formateur', ?, ?, ?, ?)");
            $stmt->execute([$userId, $type, $titre, $resultat['nom_fichier'], $resultat['nom_original']]);
            $succes = "Document envoyé avec succès.";
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM documents WHERE formateur_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$documents = $stmt->fetchAll();

$moisNoms = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];

$pageActive = 'formateur/documents';
$pageEyebrow = 'Mon espace';
$pageTitle = 'Mes documents';
require __DIR__ . '/includes/header.php';
?>

<?php if ($succes): ?><p class="bg-emerald-950/5 text-emerald-800 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($succes) ?></p><?php endif; ?>
<?php if ($erreur): ?><p class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>

<div class="bg-white border border-black/10 rounded-2xl p-6">
    <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4">Déposer un document</h2>
    <form method="POST" enctype="multipart/form-data" action="index.php?page=formateur/documents" class="grid sm:grid-cols-3 gap-4">
        <?= champCsrf() ?>
        <select name="type" required class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
            <?php foreach ($typesAutorisesFormateur as $t): ?><option value="<?= $t ?>"><?= $typesLabels[$t] ?></option><?php endforeach; ?>
        </select>
        <input type="text" name="titre" placeholder="Titre du document" required class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <input type="file" name="document" required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-3 py-2 text-sm outline-none focus:border-amber-600">
        <button type="submit" class="sm:col-span-3 bg-amber-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-amber-500 w-fit">Envoyer le document</button>
        <p class="sm:col-span-3 text-xs text-stone-400 -mt-2">Formats acceptés : PDF, JPG, PNG, DOC, DOCX — 5 Mo maximum.</p>
    </form>
</div>

<div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
    <?php if (empty($documents)): ?>
        <p class="text-center text-sm text-stone-400 py-10">Aucun document pour le moment.</p>
    <?php else: ?>
        <div class="flex flex-col divide-y divide-black/5">
            <?php foreach ($documents as $d): ?>
                <div class="flex items-center justify-between px-5 py-4 flex-wrap gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-lg bg-stone-100 flex items-center justify-center text-stone-400 shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                                <path d="M14 2v6h6" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-medium text-emerald-950 truncate">
                                <?= htmlspecialchars($d['titre']) ?>
                                <?php if ($d['type'] === 'bulletin_paie' && $d['mois'] && $d['annee']): ?><span class="text-stone-400 font-normal">— <?= $moisNoms[(int) $d['mois']] ?> <?= $d['annee'] ?></span><?php endif; ?>
                            </div>
                            <div class="text-xs text-stone-400 truncate"><?= $typesLabels[$d['type']] ?? $d['type'] ?> · déposé par <?= $d['depose_par'] === 'admin' ? "l'administrateur" : 'vous' ?> · <?= date('d/m/Y', strtotime($d['created_at'])) ?></div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <a href="index.php?page=document-fichier&id=<?= $d['id'] ?>&action=view" target="_blank" class="text-sm text-stone-500 hover:text-emerald-950 font-medium">Aperçu</a>
                        <a href="index.php?page=document-fichier&id=<?= $d['id'] ?>&action=download" class="text-sm text-amber-600 hover:text-amber-700 font-medium">Télécharger</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>