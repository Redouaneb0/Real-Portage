<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact — Real Portage</title>

<!-- Google Fonts : juste des fichiers de police hébergés par Google, pas une API à authentifier -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300..700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">

<!-- Tailwind via CDN, sans config : uniquement des classes utilitaires standards -->
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-stone-100 text-stone-900 antialiased overflow-x-hidden selection:bg-amber-400 selection:text-emerald-950 font-['Inter']">

<!-- ============ HEADER ============ -->
<header id="header" class="fixed top-0 inset-x-0 z-50 py-5 transition-all duration-500 bg-stone-100/90 backdrop-blur-md shadow-sm">
  <div class="max-w-[1180px] mx-auto px-6 md:px-8 flex items-center justify-between">
    <a href="index.php?page=home" class="flex items-center gap-2 font-['Fraunces'] font-semibold text-lg text-stone-500 tr">
      <img src="../front/asset/images/Logo Real-Portage.png" alt="Accueil Real Conseil" class="w-16 h-16 transition-colors duration-300 after:absolute after:left-0 after:-bottom-0.5 after:h-[1.5px] after:w-0 after:bg-amber-600 after:transition-all after:duration-300 hover:after:w-full">
      Real Portage
    </a>

    <div class="hidden md:flex items-center gap-8">
      <a href="index.php?page=home#definition" class="relative py-1 text-sm font-medium text-stone-500 hover:text-emerald-950 transition-colors duration-300 after:absolute after:left-0 after:-bottom-0.5 after:h-[1.5px] after:w-0 after:bg-amber-600 after:transition-all after:duration-300 hover:after:w-full">Le portage</a>
      <a href="index.php?page=home#avantages" class="relative py-1 text-sm font-medium text-stone-500 hover:text-emerald-950 transition-colors duration-300 after:absolute after:left-0 after:-bottom-0.5 after:h-[1.5px] after:w-0 after:bg-amber-600 after:transition-all after:duration-300 hover:after:w-full">Avantages</a>
      <a href="index.php?page=home#etapes" class="relative py-1 text-sm font-medium text-stone-500 hover:text-emerald-950 transition-colors duration-300 after:absolute after:left-0 after:-bottom-0.5 after:h-[1.5px] after:w-0 after:bg-amber-600 after:transition-all after:duration-300 hover:after:w-full">Démarche</a>
      <a href="index.php?page=home#temoignages" class="relative py-1 text-sm font-medium text-stone-500 hover:text-emerald-950 transition-colors duration-300 after:absolute after:left-0 after:-bottom-0.5 after:h-[1.5px] after:w-0 after:bg-amber-600 after:transition-all after:duration-300 hover:after:w-full">Témoignages</a>
      <a href="index.php?page=contact" class="relative py-1 text-sm font-medium text-emerald-950 after:absolute after:left-0 after:-bottom-0.5 after:h-[1.5px] after:w-full after:bg-amber-600">Contact</a>
    </div>

    <a href="index.php?page=login" class="hidden md:inline-flex items-center gap-2 font-semibold text-sm px-6 py-3 rounded-full bg-emerald-950 text-stone-100 hover:-translate-y-0.5 hover:shadow-xl transition-all duration-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-amber-600 focus-visible:outline-offset-2"> Inscription / Connexion </a>

    <button id="hamburger" aria-label="Ouvrir le menu" class="md:hidden flex flex-col gap-1.5">
      <span class="w-6 h-0.5 bg-emerald-950 rounded-full"></span>
      <span class="w-6 h-0.5 bg-emerald-950 rounded-full"></span>
      <span class="w-6 h-0.5 bg-emerald-950 rounded-full"></span>
    </button>
  </div>
</header>

<!-- ============ MENU MOBILE ============ -->
<div id="mobileMenu" class="hidden fixed inset-0 bg-blue-950 z-40 flex-col justify-center items-start gap-8 px-10">
  <a href="index.php?page=home#definition" class="mlink font-['Fraunces'] text-3xl text-white">Le portage</a>
  <a href="index.php?page=home#avantages" class="mlink font-['Fraunces'] text-3xl text-white">Avantages</a>
  <a href="index.php?page=home#etapes" class="mlink font-['Fraunces'] text-3xl text-white">Démarche</a>
  <a href="index.php?page=home#temoignages" class="mlink font-['Fraunces'] text-3xl text-white">Témoignages</a>
  <a href="index.php?page=contact" class="mlink font-['Fraunces'] text-3xl text-amber-400">Contact</a>
</div>

<!-- ============ CONTACT (page dédiée) ============ -->
<section class="relative pt-40 md:pt-48 pb-24 md:pb-32 bg-blue-950 text-stone-100 overflow-hidden" id="contact">
  <div class="absolute inset-0 bg-[radial-gradient(50%_60%_at_100%_100%,rgba(217,119,6,0.18),transparent_60%)] pointer-events-none"></div>
  <div class="absolute inset-0 bg-[radial-gradient(40%_40%_at_0%_0%,rgba(16,185,129,0.20),transparent_60%)] pointer-events-none"></div>

  <div class="relative z-10 max-w-[1180px] mx-auto px-6 md:px-8 grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-20">
    <div class="reveal opacity-0 translate-y-7 transition-all duration-700 ease-out">
      <div class="font-['IBM_Plex_Mono'] text-xs tracking-[0.18em] uppercase text-amber-400 mb-4">Parlons de votre projet</div>
      <h1 class="font-['Fraunces'] text-3xl md:text-4xl font-semibold text-white mb-4 leading-tight">Prêt à passer d'une rive à l'autre ?</h1>
      <p class="text-stone-100/70 leading-relaxed mb-8 max-w-[440px]">Inscrivez-vous à une réunion d'information ou laissez-nous un message : nous revenons vers vous sous 48h.</p>

      <div class="flex flex-col gap-4">
        <div class="flex items-center gap-3.5 text-sm text-stone-100/85">
          <svg class="w-[18px] h-[18px] text-amber-400 flex-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.69 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.33 1.85.56 2.81.69A2 2 0 0 1 22 16.92z"/></svg>
          03 22 00 00 00
        </div>
        <div class="flex items-center gap-3.5 text-sm text-stone-100/85">
          <svg class="w-[18px] h-[18px] text-amber-400 flex-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 4h16v16H4z"/><path d="M22 6l-10 7L2 6"/></svg>
          contact@realportage.fr
        </div>
        <div class="flex items-center gap-3.5 text-sm text-stone-100/85">
          <svg class="w-[18px] h-[18px] text-amber-400 flex-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 1 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          Amiens, Somme — Picardie
        </div>
      </div>
    </div>

    <form id="contactForm" class="flex flex-col gap-4">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <input type="text" placeholder="Prénom" required class="bg-white/[0.06] border border-white/[0.18] rounded-xl px-4 py-3.5 text-sm text-white placeholder:text-stone-100/40 focus:border-amber-400 focus:bg-white/10 outline-none transition-all duration-300">
        <input type="text" placeholder="Nom" required class="bg-white/[0.06] border border-white/[0.18] rounded-xl px-4 py-3.5 text-sm text-white placeholder:text-stone-100/40 focus:border-amber-400 focus:bg-white/10 outline-none transition-all duration-300">
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <input type="email" placeholder="Email" required class="bg-white/[0.06] border border-white/[0.18] rounded-xl px-4 py-3.5 text-sm text-white placeholder:text-stone-100/40 focus:border-amber-400 focus:bg-white/10 outline-none transition-all duration-300">
        <input type="tel" placeholder="Téléphone" class="bg-white/[0.06] border border-white/[0.18] rounded-xl px-4 py-3.5 text-sm text-white placeholder:text-stone-100/40 focus:border-amber-400 focus:bg-white/10 outline-none transition-all duration-300">
      </div>
      <textarea placeholder="Votre projet en quelques mots..." class="bg-white/[0.06] border border-white/[0.18] rounded-xl px-4 py-3.5 text-sm text-white placeholder:text-stone-100/40 focus:border-amber-400 focus:bg-white/10 outline-none transition-all duration-300 min-h-[100px] resize-y"></textarea>
      <div id="formMsg" class="text-sm text-amber-400 min-h-[18px]"></div>
      <button type="submit" class="self-start inline-flex items-center gap-2 font-semibold text-sm px-6 py-3 rounded-full bg-amber-600 text-white hover:bg-amber-500 hover:-translate-y-0.5 hover:shadow-xl transition-all duration-300">Envoyer ma demande</button>
    </form>
  </div>
</section>

<!-- ============ FOOTER ============ -->
<footer class="bg-stone-200 py-12 pb-9">
  <div class="max-w-[1180px] mx-auto px-6 md:px-8">
    <div class="flex justify-between items-center flex-wrap gap-5">
      <a href="index.php?page=home" class="flex items-center gap-2 font-['Fraunces'] font-semibold text-base text-emerald-950">
        <svg class="w-6 h-6" viewBox="0 0 26 26" fill="none"><circle cx="7" cy="19" r="4" class="stroke-amber-600" stroke-width="1.6"/><circle cx="19" cy="7" r="4" class="stroke-emerald-900" stroke-width="1.6"/><path d="M10 16 C13 13 13 13 16 10" class="stroke-amber-600" stroke-width="1.6" stroke-linecap="round"/></svg>
        Real Portage
      </a>
      <div class="flex gap-7 flex-wrap">
        <a href="index.php?page=home#definition" class="text-sm text-stone-500 hover:text-emerald-950 transition-colors duration-300">Le portage</a>
        <a href="index.php?page=home#avantages" class="text-sm text-stone-500 hover:text-emerald-950 transition-colors duration-300">Avantages</a>
        <a href="index.php?page=home#etapes" class="text-sm text-stone-500 hover:text-emerald-950 transition-colors duration-300">Démarche</a>
        <a href="index.php?page=home#temoignages" class="text-sm text-stone-500 hover:text-emerald-950 transition-colors duration-300">Témoignages</a>
        <a href="index.php?page=contact" class="text-sm text-stone-500 hover:text-emerald-950 transition-colors duration-300">Contact</a>
      </div>
    </div>
    <div class="mt-8 pt-6 border-t border-black/10 text-xs text-stone-500 flex justify-between flex-wrap gap-2.5">
      <span>© 2026 Real Portage — Société de portage salarial en Picardie.</span>
      <span>Mentions légales · Confidentialité</span>
    </div>
  </div>
</footer>

<script>
  // état du header au scroll
  const header = document.getElementById('header');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 30) {
      header.classList.add('bg-stone-100/90', 'backdrop-blur-md', 'shadow-sm', 'py-3.5');
      header.classList.remove('py-5');
    } else {
      header.classList.remove('py-3.5');
      header.classList.add('py-5');
    }
  });

  // menu mobile
  const hamburger = document.getElementById('hamburger');
  const mobileMenu = document.getElementById('mobileMenu');
  hamburger.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
    mobileMenu.classList.toggle('flex');
  });
  document.querySelectorAll('.mlink').forEach(l => l.addEventListener('click', () => {
    mobileMenu.classList.add('hidden');
    mobileMenu.classList.remove('flex');
  }));

  // révélation au scroll
  const revealEls = document.querySelectorAll('.reveal');
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.remove('opacity-0', 'translate-y-7');
        e.target.classList.add('opacity-100', 'translate-y-0');
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.15 });
  revealEls.forEach(el => io.observe(el));

  // formulaire de contact (démo, sans backend)
  document.getElementById('contactForm').addEventListener('submit', function (e) {
    e.preventDefault();
    document.getElementById('formMsg').textContent = "Merci ! Votre demande a bien été envoyée — nous vous répondrons rapidement.";
    this.reset();
  });
</script>
</body>
</html>