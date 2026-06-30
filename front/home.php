<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Real Portage — Portage salarial en Picardie depuis 1995</title>

<!-- Google Fonts : juste des fichiers de police hébergés par Google, pas une API à authentifier -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300..700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">

<!-- Tailwind via CDN, sans config : uniquement des classes utilitaires standards -->
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-stone-100 text-stone-900 antialiased overflow-x-hidden selection:bg-amber-400 selection:text-emerald-950 font-['Inter']">

<!-- ============ HEADER ============ -->
<header id="header" class="fixed top-0 inset-x-0 z-50 py-5 transition-all duration-500">
  <div class="max-w-[1180px] mx-auto px-6 md:px-8 flex items-center justify-between">
    <a href="index.php" class="flex items-center gap-2 font-['Fraunces'] font-semibold text-lg text-stone-500 tr">
      <img src="../front/asset/images/Logo Real-Portage.png" alt="Accueil Real Conseil" class="w-16 h-16 transition-colors duration-300 after:absolute after:left-0 after:-bottom-0.5 after:h-[1.5px] after:w-0 after:bg-amber-600 after:transition-all after:duration-300 hover:after:w-full">
      Real Portage
    </a>

    <div class="hidden md:flex items-center gap-8">
      <a href="#definition" class="relative py-1 text-sm font-medium text-stone-500 hover:text-emerald-950 transition-colors duration-300 after:absolute after:left-0 after:-bottom-0.5 after:h-[1.5px] after:w-0 after:bg-amber-600 after:transition-all after:duration-300 hover:after:w-full">Le portage</a>
      <a href="#avantages" class="relative py-1 text-sm font-medium text-stone-500 hover:text-emerald-950 transition-colors duration-300 after:absolute after:left-0 after:-bottom-0.5 after:h-[1.5px] after:w-0 after:bg-amber-600 after:transition-all after:duration-300 hover:after:w-full">Avantages</a>
      <a href="#etapes" class="relative py-1 text-sm font-medium text-stone-500 hover:text-emerald-950 transition-colors duration-300 after:absolute after:left-0 after:-bottom-0.5 after:h-[1.5px] after:w-0 after:bg-amber-600 after:transition-all after:duration-300 hover:after:w-full">Démarche</a>
      <a href="#temoignages" class="relative py-1 text-sm font-medium text-stone-500 hover:text-emerald-950 transition-colors duration-300 after:absolute after:left-0 after:-bottom-0.5 after:h-[1.5px] after:w-0 after:bg-amber-600 after:transition-all after:duration-300 hover:after:w-full">Témoignages</a>
      <a href="#contact" class="relative py-1 text-sm font-medium text-stone-500 hover:text-emerald-950 transition-colors duration-300 after:absolute after:left-0 after:-bottom-0.5 after:h-[1.5px] after:w-0 after:bg-amber-600 after:transition-all after:duration-300 hover:after:w-full">Contact</a>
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
  <a href="#definition" class="mlink font-['Fraunces'] text-3xl text-white">Le portage</a>
  <a href="#avantages" class="mlink font-['Fraunces'] text-3xl text-white">Avantages</a>
  <a href="#etapes" class="mlink font-['Fraunces'] text-3xl text-white">Démarche</a>
  <a href="#temoignages" class="mlink font-['Fraunces'] text-3xl text-white">Témoignages</a>
  <a href="#contact" class="mlink font-['Fraunces'] text-3xl text-amber-400">Contact</a>
</div>

<!-- ============ HERO ============ -->
<section class="relative bg-blue-950 text-stone-100 overflow-hidden pt-40 md:pt-44 pb-24">
  <div class="absolute inset-0 bg-[radial-gradient(60%_50%_at_80%_0%,rgba(16,185,129,0.25),transparent_60%)] pointer-events-none"></div>
  <div class="absolute inset-0 bg-[radial-gradient(40%_40%_at_10%_100%,rgba(217,119,6,0.18),transparent_60%)] pointer-events-none"></div>

  <div class="relative z-10 max-w-[1180px] mx-auto px-6 md:px-8">
    <div class="max-w-[640px]">
      <div class="flex items-center gap-2 font-['IBM_Plex_Mono'] text-xs tracking-[0.18em] uppercase text-amber-400 mb-5">
        <span class="w-[7px] h-[7px] rounded-full bg-amber-600 shadow-[0_0_0_4px_rgba(217,119,6,0.25)]"></span>
        Portage salarial · Picardie depuis 1995
      </div>
      <h1 class="font-['Fraunces'] text-4xl md:text-5xl lg:text-6xl font-semibold text-white leading-[1.05] mb-6">
        D'une rive à l'autre,<br> on vous <em class="italic text-amber-400 font-medium">porte</em>.
      </h1>
      <p class="text-base md:text-lg leading-relaxed text-stone-100/80 max-w-[480px] mb-9">
        Real Portage accompagne les consultants, formateurs et experts indépendants de la Somme et de Picardie pour exercer en toute liberté — avec la sécurité du statut de salarié.
      </p>
      <div class="flex flex-wrap gap-4 mb-14">
        <a href="#contact" class="inline-flex items-center gap-2 font-semibold text-sm px-6 py-3 rounded-full bg-amber-600 text-white hover:bg-amber-500 hover:shadow-[0_14px_30px_-10px_rgba(217,119,6,0.55)] hover:-translate-y-0.5 transition-all duration-300">Réserver une réunion d'info</a>
        <a href="#definition" class="inline-flex items-center gap-2 font-semibold text-sm px-6 py-3 rounded-full border border-white/30 text-stone-100 hover:border-white hover:bg-white/10 transition-all duration-300">Comprendre le portage ↓</a>
      </div>
      <div class="flex gap-10">
        <div>
          <div class="font-['Fraunces'] text-3xl text-white" data-count="30">0</div>
          <div class="text-xs text-stone-100/60 mt-1">ans d'expérience</div>
        </div>
        <div>
          <div class="font-['Fraunces'] text-3xl text-white" data-count="100">0</div>
          <div class="text-xs text-stone-100/60 mt-1">% de votre activité</div>
        </div>
        <div>
          <div class="font-['Fraunces'] text-3xl text-white">0</div>
          <div class="text-xs text-stone-100/60 mt-1">risque administratif</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ DEFINITION ============ -->
<section class="py-24 md:py-32 bg-stone-100" id="definition">
  <div class="max-w-[1180px] mx-auto px-6 md:px-8 grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-20 items-center">
    <div class="reveal opacity-0 translate-y-7 transition-all duration-700 ease-out">
      <div class="font-['IBM_Plex_Mono'] text-xs tracking-[0.18em] uppercase text-amber-600 mb-4">Le principe</div>
      <h2 class="font-['Fraunces'] text-3xl md:text-4xl font-semibold text-emerald-950 mb-8 leading-tight">Une relation à trois,<br> pensée pour vous.</h2>
      <p class="text-stone-500 leading-relaxed text-base mb-5">Le portage salarial repose sur une relation triangulaire simple : vous démarchez vos clients et menez vos missions en totale autonomie ; Real Portage facture ces missions et les transforme en salaire, avec tous les avantages du statut salarié.</p>
      <p class="text-stone-500 leading-relaxed text-base">Vous gardez la liberté de choisir vos missions, vos clients et vos tarifs. Nous gérons la facturation, les cotisations sociales, l'assurance chômage et la retraite. Vous vous concentrez sur votre métier — nous portons le reste.</p>
    </div>

    <div class="reveal opacity-0 translate-y-7 transition-all duration-700 ease-out flex justify-center">
      <svg viewBox="0 0 420 380" fill="none" class="w-full max-w-[420px]">
        <path d="M210,50 L60,290" class="stroke-stone-300" stroke-width="1.4"/>
        <path d="M210,50 L360,290" class="stroke-stone-300" stroke-width="1.4"/>
        <path d="M60,290 L360,290" class="stroke-stone-300" stroke-width="1.4" stroke-dasharray="5 7"/>

        <g class="transition-transform duration-300 hover:scale-[1.04]">
          <circle cx="210" cy="50" r="46" class="fill-white stroke-emerald-900" stroke-width="1.4"/>
          <text x="210" y="46" text-anchor="middle" class="fill-emerald-950 text-[15px] font-semibold">Vous</text>
          <text x="210" y="64" text-anchor="middle" class="fill-stone-500 font-['IBM_Plex_Mono'] text-[10px] uppercase tracking-[0.1em]">consultant</text>
        </g>
        <g class="transition-transform duration-300 hover:scale-[1.04]">
          <circle cx="60" cy="290" r="52" class="fill-emerald-900"/>
          <text x="60" y="286" text-anchor="middle" class="fill-white text-[15px] font-semibold">Real Portage</text>
          <text x="60" y="304" text-anchor="middle" class="fill-emerald-100 font-['IBM_Plex_Mono'] text-[10px] uppercase tracking-[0.1em]">société de portage</text>
        </g>
        <g class="transition-transform duration-300 hover:scale-[1.04]">
          <circle cx="360" cy="290" r="46" class="fill-white stroke-amber-600" stroke-width="1.4"/>
          <text x="360" y="286" text-anchor="middle" class="fill-emerald-950 text-[15px] font-semibold">Client</text>
          <text x="360" y="304" text-anchor="middle" class="fill-stone-500 font-['IBM_Plex_Mono'] text-[10px] uppercase tracking-[0.1em]">entreprise</text>
        </g>
      </svg>
    </div>
  </div>
</section>

<!-- ============ AVANTAGES ============ -->
<section class="py-24 md:py-32 bg-blue-950 text-stone-100" id="avantages">
  <div class="max-w-[1180px] mx-auto px-6 md:px-8">
    <div class="reveal opacity-0 translate-y-7 transition-all duration-700 ease-out max-w-[620px] mb-14">
      <div class="font-['IBM_Plex_Mono'] text-xs tracking-[0.18em] uppercase text-amber-400 mb-4">Pourquoi le portage</div>
      <h2 class="font-['Fraunces'] text-3xl md:text-4xl font-semibold text-white mb-4 leading-tight">Toute la liberté de l'indépendance, aucune de ses inquiétudes.</h2>
      <p class="text-stone-100/70 text-base leading-relaxed">Quatre piliers qui font du portage salarial une solution durable pour exercer votre métier sereinement.</p>
    </div>

    <div class="reveal-stagger grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-px bg-white/10 rounded-2xl overflow-hidden">
      <div class="opacity-0 translate-y-6 transition-all duration-700 ease-out bg-emerald-900 p-9 min-h-[230px] flex flex-col justify-between hover:bg-emerald-800 hover:-translate-y-1 transition-all duration-400">
        <svg class="w-8 h-8 text-amber-400 mb-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 2l8 4v6c0 5-3.5 8-8 10-4.5-2-8-5-8-10V6l8-4z"/></svg>
        <div>
          <h3 class="font-semibold text-base text-white mb-2">Sécurité sociale complète</h3>
          <p class="text-sm leading-relaxed text-stone-100/65">Couverture maladie, retraite, prévoyance et droit au chômage : tous les avantages du régime général de salarié.</p>
        </div>
      </div>
      <div class="opacity-0 translate-y-6 transition-all duration-700 ease-out delay-150 bg-emerald-900 p-9 min-h-[230px] flex flex-col justify-between hover:bg-emerald-800 hover:-translate-y-1 transition-all duration-400">
        <svg class="w-8 h-8 text-amber-400 mb-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 12h18M12 3v18"/></svg>
        <div>
          <h3 class="font-semibold text-base text-white mb-2">Liberté professionnelle</h3>
          <p class="text-sm leading-relaxed text-stone-100/65">Vous choisissez vos missions, vos clients, votre rythme et vos honoraires. Personne ne décide à votre place.</p>
        </div>
      </div>
      <div class="opacity-0 translate-y-6 transition-all duration-700 ease-out delay-300 bg-emerald-900 p-9 min-h-[230px] flex flex-col justify-between hover:bg-emerald-800 hover:-translate-y-1 transition-all duration-400">
        <svg class="w-8 h-8 text-amber-400 mb-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18"/></svg>
        <div>
          <h3 class="font-semibold text-base text-white mb-2">Gestion simplifiée</h3>
          <p class="text-sm leading-relaxed text-stone-100/65">Facturation, comptabilité, déclarations fiscales et sociales : nous nous occupons de toute l'administration.</p>
        </div>
      </div>
      <div class="opacity-0 translate-y-6 transition-all duration-700 ease-out delay-500 bg-emerald-900 p-9 min-h-[230px] flex flex-col justify-between hover:bg-emerald-800 hover:-translate-y-1 transition-all duration-400">
        <svg class="w-8 h-8 text-amber-400 mb-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="7" cy="8" r="3"/><circle cx="17" cy="8" r="3"/><path d="M2 21c0-3.3 2.7-6 6-6M14 21c0-3.3 2.7-6 6-6"/></svg>
        <div>
          <h3 class="font-semibold text-base text-white mb-2">Réseau & accompagnement</h3>
          <p class="text-sm leading-relaxed text-stone-100/65">Un accompagnement personnalisé et une mise en relation avec un réseau d'experts et de clients en Picardie.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ ETAPES ============ -->
<section class="py-24 md:py-32 bg-stone-200" id="etapes">
  <div class="max-w-[1180px] mx-auto px-6 md:px-8">
    <div class="reveal opacity-0 translate-y-7 transition-all duration-700 ease-out max-w-[620px] mb-10">
      <div class="font-['IBM_Plex_Mono'] text-xs tracking-[0.18em] uppercase text-amber-600 mb-4">La démarche</div>
      <h2 class="font-['Fraunces'] text-3xl md:text-4xl font-semibold text-emerald-950 leading-tight">De la mission au salaire, en quatre étapes.</h2>
    </div>

    <div class="reveal opacity-0 translate-y-7 transition-all duration-700 ease-out flex flex-col">
      <div class="grid grid-cols-[60px_1fr] md:grid-cols-[90px_1fr] gap-6 md:gap-8 py-8 border-t border-black/10 items-start">
        <div class="font-['Fraunces'] text-3xl text-amber-600/85">01</div>
        <div>
          <h3 class="text-lg font-semibold text-emerald-950 mb-2">Vous trouvez votre mission</h3>
          <p class="text-stone-500 max-w-[560px] leading-relaxed text-sm">Vous démarchez vos clients vous-même, ou vous appuyez sur notre réseau de consultants et d'entreprises partenaires en Picardie pour décrocher vos premières missions.</p>
        </div>
      </div>
      <div class="grid grid-cols-[60px_1fr] md:grid-cols-[90px_1fr] gap-6 md:gap-8 py-8 border-t border-black/10 items-start">
        <div class="font-['Fraunces'] text-3xl text-amber-600/85">02</div>
        <div>
          <h3 class="text-lg font-semibold text-emerald-950 mb-2">Nous signons les contrats</h3>
          <p class="text-stone-500 max-w-[560px] leading-relaxed text-sm">Real Portage établit le contrat de prestation avec votre client et votre contrat de travail en CDI ou CDD porté, en toute conformité juridique.</p>
        </div>
      </div>
      <div class="grid grid-cols-[60px_1fr] md:grid-cols-[90px_1fr] gap-6 md:gap-8 py-8 border-t border-black/10 items-start">
        <div class="font-['Fraunces'] text-3xl text-amber-600/85">03</div>
        <div>
          <h3 class="text-lg font-semibold text-emerald-950 mb-2">Vous travaillez en autonomie</h3>
          <p class="text-stone-500 max-w-[560px] leading-relaxed text-sm">Vous réalisez votre mission comme vous l'entendez. Nous restons disponibles pour vous conseiller à chaque étape.</p>
        </div>
      </div>
      <div class="grid grid-cols-[60px_1fr] md:grid-cols-[90px_1fr] gap-6 md:gap-8 py-8 border-t border-b border-black/10 items-start">
        <div class="font-['Fraunces'] text-3xl text-amber-600/85">04</div>
        <div>
          <h3 class="text-lg font-semibold text-emerald-950 mb-2">Vous recevez votre salaire</h3>
          <p class="text-stone-500 max-w-[560px] leading-relaxed text-sm">Nous facturons votre client, encaissons le paiement et le transformons en bulletin de salaire, cotisations comprises.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ HISTOIRE / STATS ============ -->
<section class="py-24 md:py-32 bg-stone-100">
  <div class="max-w-[1180px] mx-auto px-6 md:px-8 grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-20 items-center">
    <div class="reveal opacity-0 translate-y-7 transition-all duration-700 ease-out">
      <div class="font-['IBM_Plex_Mono'] text-xs tracking-[0.18em] uppercase text-amber-600 mb-4">Depuis 1995</div>
      <h2 class="font-['Fraunces'] text-3xl md:text-4xl font-semibold text-emerald-950 mb-6 leading-tight">Une société de portage ancrée en Picardie.</h2>
      <p class="text-stone-500 leading-relaxed text-base mb-5">Real Portage accompagne les consultants, formateurs et experts indépendants de la région depuis trente ans. Une relation de proximité, des conseils sur mesure, et la même équipe à votre écoute dans la durée.</p>
      <p class="text-stone-500 leading-relaxed text-base">Nos consultants nous renouvellent leur confiance pendant plusieurs années — certains depuis plus d'une décennie — parce que le suivi reste humain, simple, et adapté à chaque situation.</p>
    </div>

    <div class="reveal-stagger grid grid-cols-2 gap-6">
      <div class="opacity-0 translate-y-6 transition-all duration-700 ease-out bg-white border border-black/10 rounded-2xl p-7 hover:-translate-y-1 hover:shadow-2xl transition-all duration-400">
        <div class="font-['Fraunces'] text-3xl text-emerald-950" data-count="30">0</div>
        <div class="text-sm text-stone-500 mt-1.5">années d'expérience en Picardie</div>
      </div>
      <div class="opacity-0 translate-y-6 transition-all duration-700 ease-out delay-150 bg-white border border-black/10 rounded-2xl p-7 hover:-translate-y-1 hover:shadow-2xl transition-all duration-400">
        <div class="font-['Fraunces'] text-3xl text-emerald-950" data-count="750">0</div>
        <div class="text-sm text-stone-500 mt-1.5">métiers exerçables en portage</div>
      </div>
      <div class="opacity-0 translate-y-6 transition-all duration-700 ease-out delay-300 bg-white border border-black/10 rounded-2xl p-7 hover:-translate-y-1 hover:shadow-2xl transition-all duration-400">
        <div class="font-['Fraunces'] text-3xl text-emerald-950" data-count="3">0</div>
        <div class="text-sm text-stone-500 mt-1.5">départements accompagnés</div>
      </div>
      <div class="opacity-0 translate-y-6 transition-all duration-700 ease-out delay-500 bg-white border border-black/10 rounded-2xl p-7 hover:-translate-y-1 hover:shadow-2xl transition-all duration-400">
        <div class="font-['Fraunces'] text-3xl text-emerald-950" data-count="10">0</div>
        <div class="text-sm text-stone-500 mt-1.5">ans, durée moyenne de fidélité</div>
      </div>
    </div>
  </div>
</section>

<!-- ============ TEMOIGNAGES ============ -->
<section class="py-24 md:py-32 bg-blue-950 text-stone-100 overflow-hidden" id="temoignages">
  <div class="max-w-[1180px] mx-auto px-6 md:px-8">
    <div class="reveal opacity-0 translate-y-7 transition-all duration-700 ease-out max-w-[620px] mb-12">
      <div class="font-['IBM_Plex_Mono'] text-xs tracking-[0.18em] uppercase text-amber-400 mb-4">Ils nous font confiance</div>
      <h2 class="font-['Fraunces'] text-3xl md:text-4xl font-semibold text-white leading-tight">Des relations qui durent, par-delà les missions.</h2>
    </div>

    <div class="reveal opacity-0 translate-y-7 transition-all duration-700 ease-out relative">
      <div class="flex gap-6 transition-transform duration-600" id="tTrack">
        <div class="flex-none w-full md:w-[calc(50%-12px)] bg-white/[0.06] border border-white/[0.14] rounded-2xl p-8 backdrop-blur-sm">
          <p class="font-['Fraunces'] text-lg font-light leading-relaxed mb-6">"Trois ans de partenariat avec Real Portage, et un vrai lien s'est tissé : simplicité, professionnalisme et une adaptation sur mesure à chacune de mes demandes."</p>
          <div class="font-['IBM_Plex_Mono'] text-sm text-stone-100/65">Consultant en portage depuis 2021</div>
        </div>
        <div class="flex-none w-full md:w-[calc(50%-12px)] bg-white/[0.06] border border-white/[0.14] rounded-2xl p-8 backdrop-blur-sm">
          <p class="font-['Fraunces'] text-lg font-light leading-relaxed mb-6">"Porté depuis 2005, j'ai toujours trouvé une équipe réactive et à l'écoute, capable de répondre à mes contraintes tout en gardant la sécurité d'un statut salarié."</p>
          <div class="font-['IBM_Plex_Mono'] text-sm text-stone-100/65">Consultant en portage depuis 2005</div>
        </div>
        <div class="flex-none w-full md:w-[calc(50%-12px)] bg-white/[0.06] border border-white/[0.14] rounded-2xl p-8 backdrop-blur-sm">
          <p class="font-['Fraunces'] text-lg font-light leading-relaxed mb-6">"Real Portage est ma société de portage depuis plus de dix ans. J'apprécie leur souplesse et la relation de confiance qu'ils entretiennent avec leurs consultants."</p>
          <div class="font-['IBM_Plex_Mono'] text-sm text-stone-100/65">Consultant en portage depuis plus de 10 ans</div>
        </div>
      </div>

      <div class="flex gap-3.5 mt-9">
        <button id="tPrev" aria-label="Témoignage précédent" class="w-11 h-11 rounded-full border border-white/30 text-white flex items-center justify-center hover:bg-amber-600 hover:border-amber-600 hover:scale-105 transition-all duration-300">←</button>
        <button id="tNext" aria-label="Témoignage suivant" class="w-11 h-11 rounded-full border border-white/30 text-white flex items-center justify-center hover:bg-amber-600 hover:border-amber-600 hover:scale-105 transition-all duration-300">→</button>
      </div>
    </div>
  </div>
</section>

<!-- ============ REGIONS ============ -->
<section class="py-24 md:py-32 bg-stone-100">
  <div class="max-w-[1180px] mx-auto px-6 md:px-8 grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-16 items-center">
    <div class="reveal opacity-0 translate-y-7 transition-all duration-700 ease-out">
      <div class="font-['IBM_Plex_Mono'] text-xs tracking-[0.18em] uppercase text-amber-600 mb-4">Zone d'intervention</div>
      <h2 class="font-['Fraunces'] text-3xl md:text-4xl font-semibold text-emerald-950 leading-tight">Présents partout en Picardie.</h2>
      <p class="text-stone-500 mt-4 leading-relaxed text-base">Amiens, Beauvais, Saint-Quentin, Compiègne... nos consultants exercent dans toute la région, accompagnés par une équipe locale qui connaît le territoire et son tissu économique.</p>
      <div class="flex flex-wrap gap-2.5 mt-6">
        <div class="font-['IBM_Plex_Mono'] text-xs px-4 py-2.5 rounded-full border border-black/10 text-stone-500 hover:border-amber-600 hover:text-emerald-950 hover:bg-white transition-all duration-300">Somme (80)</div>
        <div class="font-['IBM_Plex_Mono'] text-xs px-4 py-2.5 rounded-full border border-black/10 text-stone-500 hover:border-amber-600 hover:text-emerald-950 hover:bg-white transition-all duration-300">Oise (60)</div>
        <div class="font-['IBM_Plex_Mono'] text-xs px-4 py-2.5 rounded-full border border-black/10 text-stone-500 hover:border-amber-600 hover:text-emerald-950 hover:bg-white transition-all duration-300">Aisne (02)</div>
        <div class="font-['IBM_Plex_Mono'] text-xs px-4 py-2.5 rounded-full border border-black/10 text-stone-500 hover:border-amber-600 hover:text-emerald-950 hover:bg-white transition-all duration-300">Amiens</div>
        <div class="font-['IBM_Plex_Mono'] text-xs px-4 py-2.5 rounded-full border border-black/10 text-stone-500 hover:border-amber-600 hover:text-emerald-950 hover:bg-white transition-all duration-300">Beauvais</div>
        <div class="font-['IBM_Plex_Mono'] text-xs px-4 py-2.5 rounded-full border border-black/10 text-stone-500 hover:border-amber-600 hover:text-emerald-950 hover:bg-white transition-all duration-300">Compiègne</div>
        <div class="font-['IBM_Plex_Mono'] text-xs px-4 py-2.5 rounded-full border border-black/10 text-stone-500 hover:border-amber-600 hover:text-emerald-950 hover:bg-white transition-all duration-300">Saint-Quentin</div>
      </div>
    </div>

    <div class="reveal opacity-0 translate-y-7 transition-all duration-700 ease-out flex justify-center">
      <svg viewBox="0 0 300 300" fill="none" class="w-full max-w-[380px] aspect-square">
        <circle cx="150" cy="150" r="120" class="stroke-stone-300" stroke-width="1" stroke-dasharray="4 6"/>
        <circle cx="150" cy="150" r="80" class="stroke-stone-300" stroke-width="1" stroke-dasharray="4 6"/>
        <circle cx="150" cy="150" r="8" class="fill-emerald-900"/>
        <text x="150" y="135" text-anchor="middle" class="fill-emerald-900 font-['IBM_Plex_Mono'] text-[10px] uppercase tracking-[0.1em]">AMIENS</text>
        <circle cx="95" cy="95" r="6" class="fill-amber-600"/>
        <text x="95" y="80" text-anchor="middle" class="fill-stone-500 font-['IBM_Plex_Mono'] text-[10px] uppercase tracking-[0.1em]">BEAUVAIS</text>
        <circle cx="220" cy="100" r="6" class="fill-amber-600"/>
        <text x="220" y="85" text-anchor="middle" class="fill-stone-500 font-['IBM_Plex_Mono'] text-[10px] uppercase tracking-[0.1em]">ST-QUENTIN</text>
        <circle cx="210" cy="220" r="6" class="fill-amber-600"/>
        <text x="210" y="238" text-anchor="middle" class="fill-stone-500 font-['IBM_Plex_Mono'] text-[10px] uppercase tracking-[0.1em]">COMPIÈGNE</text>
      </svg>
    </div>
  </div>
</section>

<!-- ============ CONTACT ============ -->
<section class="relative py-24 md:py-32 bg-blue-950 text-stone-100 overflow-hidden" id="contact">
  <div class="absolute inset-0 bg-[radial-gradient(50%_60%_at_100%_100%,rgba(217,119,6,0.18),transparent_60%)] pointer-events-none"></div>

  <div class="relative z-10 max-w-[1180px] mx-auto px-6 md:px-8 grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-20">
    <div class="reveal opacity-0 translate-y-7 transition-all duration-700 ease-out">
      <div class="font-['IBM_Plex_Mono'] text-xs tracking-[0.18em] uppercase text-amber-400 mb-4">Parlons de votre projet</div>
      <h2 class="font-['Fraunces'] text-3xl md:text-4xl font-semibold text-white mb-4 leading-tight">Prêt à passer d'une rive à l'autre ?</h2>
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
      <a href="index.php" class="flex items-center gap-2 font-['Fraunces'] font-semibold text-base text-emerald-950">
        <svg class="w-6 h-6" viewBox="0 0 26 26" fill="none"><circle cx="7" cy="19" r="4" class="stroke-amber-600" stroke-width="1.6"/><circle cx="19" cy="7" r="4" class="stroke-emerald-900" stroke-width="1.6"/><path d="M10 16 C13 13 13 13 16 10" class="stroke-amber-600" stroke-width="1.6" stroke-linecap="round"/></svg>
        Real Portage
      </a>
      <div class="flex gap-7 flex-wrap">
        <a href="#definition" class="text-sm text-stone-500 hover:text-emerald-950 transition-colors duration-300">Le portage</a>
        <a href="#avantages" class="text-sm text-stone-500 hover:text-emerald-950 transition-colors duration-300">Avantages</a>
        <a href="#etapes" class="text-sm text-stone-500 hover:text-emerald-950 transition-colors duration-300">Démarche</a>
        <a href="#temoignages" class="text-sm text-stone-500 hover:text-emerald-950 transition-colors duration-300">Témoignages</a>
        <a href="#contact" class="text-sm text-stone-500 hover:text-emerald-950 transition-colors duration-300">Contact</a>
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
      header.classList.remove('bg-stone-100/90', 'backdrop-blur-md', 'shadow-sm', 'py-3.5');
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

  // révélation au scroll (éléments simples)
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

  // révélation au scroll en cascade (groupes de cartes)
  const staggerEls = document.querySelectorAll('.reveal-stagger');
  const sio = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        Array.from(e.target.children).forEach(child => {
          child.classList.remove('opacity-0', 'translate-y-6');
          child.classList.add('opacity-100', 'translate-y-0');
        });
        sio.unobserve(e.target);
      }
    });
  }, { threshold: 0.15 });
  staggerEls.forEach(el => sio.observe(el));

  // compteurs animés
  const counters = document.querySelectorAll('[data-count]');
  const cio = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el = entry.target;
        const target = parseInt(el.dataset.count, 10);
        const dur = 1400;
        const start = performance.now();
        function tick(now) {
          const p = Math.min((now - start) / dur, 1);
          const eased = 1 - Math.pow(1 - p, 3);
          el.textContent = Math.round(target * eased);
          if (p < 1) requestAnimationFrame(tick);
          else el.textContent = target;
        }
        requestAnimationFrame(tick);
        cio.unobserve(el);
      }
    });
  }, { threshold: 0.4 });
  counters.forEach(c => cio.observe(c));

  // slider de témoignages
  const track = document.getElementById('tTrack');
  const cards = track.children.length;
  let idx = 0;
  function cardWidth() {
    return track.children[0].getBoundingClientRect().width + 24;
  }
  function update() { track.style.transform = `translateX(-${idx * cardWidth()}px)`; }
  document.getElementById('tNext').addEventListener('click', () => { idx = Math.min(idx + 1, cards - 1); update(); });
  document.getElementById('tPrev').addEventListener('click', () => { idx = Math.max(idx - 1, 0); update(); });
  window.addEventListener('resize', update);

  // formulaire de contact (démo, sans backend)
  document.getElementById('contactForm').addEventListener('submit', function (e) {
    e.preventDefault();
    document.getElementById('formMsg').textContent = "Merci ! Votre demande a bien été envoyée — nous vous répondrons rapidement.";
    this.reset();
  });
</script>
</body>
</html>