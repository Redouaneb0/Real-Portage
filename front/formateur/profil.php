<?php
// front/formateur/profil.php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';
require_once __DIR__ . '/../../back/config/validations.php';

verifierCompteEnBase($pdo);
exigerConnexion();
exigerRole('formateur');

$userId = $_SESSION['user_id'];
$erreur = '';
$succes = '';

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
    } elseif (!nomValide($nom)) {
        $erreur = messageNomValide('Le nom');
    } elseif (!nomValide($prenom)) {
        $erreur = messageNomValide('Le prénom');
    } elseif ($telephone !== '' && !telephoneValide($telephone)) {
        $erreur = "Le numéro de téléphone n'est pas valide (format attendu : 06 12 34 56 78).";
    } else {
        if ($telephone !== '') {
            $telephone = normaliserTelephone($telephone);
        }
        $stmt = $pdo->prepare("UPDATE profils SET nom=?, prenom=?, telephone=?, specialites=?, bio=?, diplomes=?, experience=? WHERE user_id=?");
        $stmt->execute([$nom, $prenom, $telephone, $specialites, $bio, $diplomes, $experience, $userId]);
        $succes = "Profil mis à jour avec succès.";
    }
}

$stmt = $pdo->prepare("SELECT u.email, p.nom, p.prenom, p.telephone, p.specialites, p.bio, p.diplomes, p.experience FROM users u LEFT JOIN profils p ON p.user_id = u.id WHERE u.id = ?");
$stmt->execute([$userId]);
$profil = $stmt->fetch();

$pageActive = '';
$pageEyebrow = 'Mon espace';
$pageTitle = 'Mon profil';
require __DIR__ . '/includes/header.php';
?>

<?php if ($succes): ?><p class="bg-emerald-950/5 text-emerald-800 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($succes) ?></p><?php endif; ?>
<?php if ($erreur): ?><p class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-xl"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>

<div class="bg-white border border-black/10 rounded-2xl p-6">
    <h2 class="font-['Fraunces'] text-lg font-semibold text-emerald-950 mb-4">Informations personnelles</h2>
    <form method="POST" action="index.php?page=formateur/profil" class="grid sm:grid-cols-2 gap-4">
        <input type="text" name="nom" placeholder="Nom" required
            pattern="[A-Za-zÀ-ÖØ-öø-ÿ' -]{2,}" title="Lettres uniquement, 2 caractères minimum"
            value="<?= htmlspecialchars($profil['nom'] ?? '') ?>" class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <input type="text" name="prenom" placeholder="Prénom" required
            pattern="[A-Za-zÀ-ÖØ-öø-ÿ' -]{2,}" title="Lettres uniquement, 2 caractères minimum"
            value="<?= htmlspecialchars($profil['prenom'] ?? '') ?>" class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <div>
            <label class="block text-xs text-stone-500 mb-1">Adresse email</label>
            <div class="text-sm text-emerald-950 font-medium bg-stone-100 border border-black/10 rounded-xl px-4 py-2.5"><?= htmlspecialchars($profil['email'] ?? '') ?></div>
        </div>
        <input type="tel" name="telephone" placeholder="06 12 34 56 78" pattern="^(?:(?:\+33|0)\s?[1-9](?:[\s.-]?\d{2}){4})$" title="Format attendu : 06 12 34 56 78" value="<?= htmlspecialchars($profil['telephone'] ?? '') ?>" class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <input type="text" name="specialites" placeholder="Spécialités (ex: Excel, PHP...)" value="<?= htmlspecialchars($profil['specialites'] ?? '') ?>" class="sm:col-span-2 w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <textarea name="bio" placeholder="Présentation courte" rows="3" class="sm:col-span-2 w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600"><?= htmlspecialchars($profil['bio'] ?? '') ?></textarea>
        <textarea name="diplomes" placeholder="Diplômes" rows="2" class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600"><?= htmlspecialchars($profil['diplomes'] ?? '') ?></textarea>
        <textarea name="experience" placeholder="Expérience" rows="2" class="w-full min-w-0 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600"><?= htmlspecialchars($profil['experience'] ?? '') ?></textarea>
        <div class="sm:col-span-2">
            <button type="submit" class="bg-amber-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-amber-500">Enregistrer les modifications</button>
        </div>
    </form>
    <p class="text-xs text-stone-400 mt-3">L'email ne peut pas être modifié ici. Contactez l'administrateur si besoin.</p>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>