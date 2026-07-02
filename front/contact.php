<?php
$pageTitle   = 'Contact — Real Portage';
$currentPage = 'contact';
require __DIR__ . '/includes/header.php';
?>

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

<?php require __DIR__ . '/includes/footer.php'; ?>