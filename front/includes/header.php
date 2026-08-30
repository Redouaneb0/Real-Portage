<?php
require_once __DIR__ . '/../../back/config/database.php';
require_once __DIR__ . '/../../back/config/auth.php';

// Si le compte de la session a été supprimé ou désactivé entre-temps, on déconnecte.
verifierCompteEnBase($pdo);

// $pageTitle et $currentPage doivent être définis dans la page avant l'include
// ex: $pageTitle = "Contact — Real Portage"; $currentPage = "contact";
$pageTitle   = $pageTitle   ?? 'Real Portage';
$currentPage = $currentPage ?? 'home';

// Classe active pour le lien de nav courant
function navClass(string $page, string $current): string {
    return $page === $current
        ? "relative py-1 text-sm font-medium text-emerald-950 after:absolute after:left-0 after:-bottom-0.5 after:h-[1.5px] after:w-full after:bg-amber-600"
        : "relative py-1 text-sm font-medium text-stone-500 hover:text-emerald-950 transition-colors duration-300 after:absolute after:left-0 after:-bottom-0.5 after:h-[1.5px] after:w-0 after:bg-amber-600 after:transition-all after:duration-300 hover:after:w-full";
}

// Préfixe des liens de section : ancres directes sur la home, liens cross-page ailleurs
$prefix = ($currentPage === 'home') ? '' : '?page=home';
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300..700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body data-page="<?= $currentPage ?>" class="bg-stone-100 text-stone-900 antialiased overflow-x-hidden selection:bg-amber-400 selection:text-emerald-950 font-['Inter']">

<!-- ============ HEADER ============ -->
<?php
// Sur la home, le header démarre transparent (hero bleu derrière) et devient blanc au scroll.
// Sur les autres pages, il démarre directement blanc.
$headerBg    = ($currentPage === 'home') ? '' : 'bg-stone-100/90 backdrop-blur-md shadow-sm';
$logoColor   = ($currentPage === 'home') ? 'text-white' : 'text-stone-500';
?>
<header id="header" class="fixed top-0 inset-x-0 z-50 py-5 transition-all duration-500 <?= $headerBg ?>">
  <div class="max-w-[1180px] mx-auto px-6 md:px-8 flex items-center justify-between">
    <a href="?page=home" class="flex items-center gap-2 font-['Fraunces'] font-semibold text-lg <?= $logoColor ?>">
      <img src="asset/images/Logo Real-Portage.png" alt="Accueil Real Portage" class="w-16 h-16">
      Real Portage
    </a>

    <div class="hidden md:flex items-center gap-8">
      <a href="<?= $prefix ?>#definition"   class="<?= navClass('definition',   $currentPage) ?>">Le portage</a>
      <a href="<?= $prefix ?>#avantages"    class="<?= navClass('avantages',    $currentPage) ?>">Avantages</a>
      <a href="<?= $prefix ?>#etapes"       class="<?= navClass('etapes',       $currentPage) ?>">Démarche</a>
      <a href="<?= $prefix ?>#temoignages"  class="<?= navClass('temoignages',  $currentPage) ?>">Témoignages</a>
      <a href="?page=contact"               class="<?= navClass('contact',      $currentPage) ?>">Contact</a>
    </div>

    <?php if (estConnecte()): ?>
      <a href="?page=logout" class="hidden md:inline-flex items-center gap-2 font-semibold text-sm px-6 py-3 rounded-full bg-emerald-950 text-stone-100 hover:-translate-y-0.5 hover:shadow-xl transition-all duration-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-amber-600 focus-visible:outline-offset-2">
        <svg class="w-[16px] h-[16px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
          <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
          <path d="M16 17l5-5-5-5"/>
          <path d="M21 12H9"/>
        </svg>
        Déconnexion
      </a>
    <?php else: ?>
      <a href="?page=register" class="hidden md:inline-flex items-center gap-2 font-semibold text-sm px-6 py-3 rounded-full bg-emerald-950 text-stone-100 hover:-translate-y-0.5 hover:shadow-xl transition-all duration-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-amber-600 focus-visible:outline-offset-2">
        <svg class="w-[16px] h-[16px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
          <circle cx="12" cy="8" r="4"/>
          <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
        </svg>
        Inscription / Connexion
      </a>
    <?php endif; ?>

    <button id="hamburger" aria-label="Ouvrir le menu" class="md:hidden flex flex-col gap-1.5">
      <span class="w-6 h-0.5 bg-emerald-950 rounded-full"></span>
      <span class="w-6 h-0.5 bg-emerald-950 rounded-full"></span>
      <span class="w-6 h-0.5 bg-emerald-950 rounded-full"></span>
    </button>
  </div>
</header>

<!-- ============ MENU MOBILE ============ -->
<div id="mobileMenu" class="hidden md:hidden fixed inset-0 bg-blue-950 z-40 flex-col justify-center items-start gap-8 px-10">
  <a href="<?= $prefix ?>#definition"  class="mlink font-['Fraunces'] text-3xl text-white">Le portage</a>
  <a href="<?= $prefix ?>#avantages"   class="mlink font-['Fraunces'] text-3xl text-white">Avantages</a>
  <a href="<?= $prefix ?>#etapes"      class="mlink font-['Fraunces'] text-3xl text-white">Démarche</a>
  <a href="<?= $prefix ?>#temoignages" class="mlink font-['Fraunces'] text-3xl text-white">Témoignages</a>
  <a href="?page=contact"              class="mlink font-['Fraunces'] text-3xl <?= $currentPage === 'contact' ? 'text-amber-400' : 'text-white' ?>">Contact</a>
  <?php if (estConnecte()): ?>
    <a href="?page=logout" class="mlink font-['Fraunces'] text-3xl text-amber-400 flex items-center gap-3">
      <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
        <path d="M16 17l5-5-5-5"/>
        <path d="M21 12H9"/>
      </svg>
      Déconnexion
    </a>
  <?php else: ?>
    <a href="?page=register" class="mlink font-['Fraunces'] text-3xl text-amber-400 flex items-center gap-3">
      <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
        <circle cx="12" cy="8" r="4"/>
        <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
      </svg>
      Connexion
    </a>
  <?php endif; ?>
</div>