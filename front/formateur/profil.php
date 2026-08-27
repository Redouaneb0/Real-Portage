<?php
// front/formateur/profil.php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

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
    } else {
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

<div class="bg-white border border-black/10 rounded-2xl p-6 max-w-2xl">
    <div class="mb-5">
        <label class="block text-xs text-stone-500 mb-1">Adresse email</label>
        <div class="text-sm text-emerald-950 font-medium"><?= htmlspecialchars($profil['email'] ?? '') ?></div>
        <p class="text-xs text-stone-400 mt-1">L'email ne peut pas être modifié ici. Contactez l'administrateur si besoin.</p>
    </div>

    <form method="POST" action="index.php?page=formateur/profil" class="grid sm:grid-cols-2 gap-4">
        <input type="text" name="nom" placeholder="Nom" required value="<?= htmlspecialchars($profil['nom'] ?? '') ?>" class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <input type="text" name="prenom" placeholder="Prénom" required value="<?= htmlspecialchars($profil['prenom'] ?? '') ?>" class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <input type="tel" name="telephone" placeholder="Téléphone" value="<?= htmlspecialchars($profil['telephone'] ?? '') ?>" class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <input type="text" name="specialites" placeholder="Spécialités (ex: Excel, PHP...)" value="<?= htmlspecialchars($profil['specialites'] ?? '') ?>" class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600">
        <textarea name="bio" placeholder="Présentation courte" rows="3" class="sm:col-span-2 bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600"><?= htmlspecialchars($profil['bio'] ?? '') ?></textarea>
        <textarea name="diplomes" placeholder="Diplômes" rows="2" class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600"><?= htmlspecialchars($profil['diplomes'] ?? '') ?></textarea>
        <textarea name="experience" placeholder="Expérience" rows="2" class="bg-stone-50 border border-black/10 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-amber-600"><?= htmlspecialchars($profil['experience'] ?? '') ?></textarea>
        <button type="submit" class="sm:col-span-2 bg-amber-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-amber-500 w-fit">Enregistrer les modifications</button>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>