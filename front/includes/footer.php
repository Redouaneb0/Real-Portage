<!-- ============ FOOTER ============ -->
<footer class="bg-stone-200 py-12 pb-9">
  <div class="max-w-[1180px] mx-auto px-6 md:px-8">
    <div class="flex justify-between items-center flex-wrap gap-5">
      <a href="index.php?page=home" class="flex items-center gap-2 font-['Fraunces'] font-semibold text-base text-emerald-950">
        <svg class="w-6 h-6" viewBox="0 0 26 26" fill="none">
          <circle cx="7" cy="19" r="4" class="stroke-amber-600" stroke-width="1.6"/>
          <circle cx="19" cy="7" r="4" class="stroke-emerald-900" stroke-width="1.6"/>
          <path d="M10 16 C13 13 13 13 16 10" class="stroke-amber-600" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        Real Portage
      </a>
      <div class="flex gap-7 flex-wrap">
        <a href="index.php?page=home#definition"  class="text-sm text-stone-500 hover:text-emerald-950 transition-colors duration-300">Le portage</a>
        <a href="index.php?page=home#avantages"   class="text-sm text-stone-500 hover:text-emerald-950 transition-colors duration-300">Avantages</a>
        <a href="index.php?page=home#etapes"      class="text-sm text-stone-500 hover:text-emerald-950 transition-colors duration-300">Démarche</a>
        <a href="index.php?page=home#temoignages" class="text-sm text-stone-500 hover:text-emerald-950 transition-colors duration-300">Témoignages</a>
        <a href="index.php?page=contact"          class="text-sm text-stone-500 hover:text-emerald-950 transition-colors duration-300">Contact</a>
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
  // Sur la home, le header démarre transparent et devient blanc dès qu'on scroll.
  const header = document.getElementById('header');
  const isHome = document.body.dataset.page === 'home';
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
</script>
</body>
</html>