<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mot de passe oublié — Real Portage</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300..700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="../front/asset/css/password.css">
</head>

<body>
  <div class="layout">

    <!-- ============ HERO GAUCHE ============ -->
    <div class="hero">
      <a href="index.php?page=home" class="hero-logo">
        <img src="../front/asset/images/Logo Real-Portage.png" alt="Accueil Real Portage">
        Real Portage
      </a>

      <div class="hero-body">
        <div class="hero-eyebrow">
          <span></span>
          Espace consultant
        </div>
        <h1 class="hero-title">Réinitialisez<br>votre mot de passe.</h1>
        <p class="hero-desc">
          Entrez votre adresse email et nous vous enverrons un lien pour créer un nouveau mot de passe en quelques secondes.
        </p>
      </div>

      <div class="hero-card">
        <p>"Real Portage est ma société de portage depuis plus de dix ans. La relation de confiance avec leur équipe ne s'est jamais démentie."</p>
        <cite>Consultant en portage depuis plus de 10 ans</cite>
      </div>
    </div>

    <!-- ============ FORMULAIRE DROITE ============ -->
    <div class="form-panel">
      <div class="form-inner">

        <!-- logo mobile uniquement -->
        <a href="index.php?page=home" class="logo-mobile">
          <svg width="24" height="24" viewBox="0 0 26 26" fill="none">
            <circle cx="7" cy="19" r="4" stroke="#d97706" stroke-width="1.6"/>
            <circle cx="19" cy="7" r="4" stroke="#052e16" stroke-width="1.6"/>
            <path d="M10 16 C13 13 13 13 16 10" stroke="#d97706" stroke-width="1.6" stroke-linecap="round"/>
          </svg>
          Real Portage
        </a>

        <div class="form-eyebrow">Mot de passe oublié</div>
        <h2 class="form-title">Réinitialiser votre mot de passe</h2>
        <p class="form-subtitle">Indiquez l'adresse email associée à votre compte. Vous recevrez un lien valable 30 minutes.</p>

        <!-- Formulaire -->
        <form id="passwordForm">
          <div class="field">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" placeholder="vous@exemple.fr" required autocomplete="email">
          </div>

          <div id="formMsg" class="form-msg"></div>

          <button type="submit" class="btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.69 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.33 1.85.56 2.81.69A2 2 0 0 1 22 16.92z"/>
            </svg>
            Envoyer le lien de réinitialisation
          </button>
        </form>

        <!-- Confirmation (affichée après envoi) -->
        <div class="confirm-box" id="confirmBox">
          <svg class="confirm-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
          </svg>
          <h3>Email envoyé !</h3>
          <p>Si un compte est associé à cette adresse, vous recevrez un email dans quelques instants. Pensez à vérifier vos spams.</p>
        </div>

        <p class="back-link">
          Vous vous souvenez de votre mot de passe ?
          <a href="index.php?page=login">Se connecter</a>
        </p>
      </div>
    </div>

  </div>

  <script>
    const form       = document.getElementById('passwordForm');
    const formMsg    = document.getElementById('formMsg');
    const confirmBox = document.getElementById('confirmBox');

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      // Cacher le formulaire, afficher la confirmation
      form.style.display = 'none';
      confirmBox.classList.add('visible');
      formMsg.textContent = '';
    });
  </script>
</body>
</html>