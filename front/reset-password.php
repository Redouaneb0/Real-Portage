<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nouveau mot de passe — Real Portage</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300..700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="../front/asset/css/reset.css">
</head>

<body>
  <div class="layout">

    <!-- ============ HERO GAUCHE ============ -->
    <div class="hero">
      <a href="home.php?page=home" class="hero-logo">
        <img src="../front/asset/images/Logo Real-Portage.png" alt="Accueil Real Portage">
        Real Portage
      </a>

      <div class="hero-body">
        <div class="hero-eyebrow">
          <span></span>
          Sécurité du compte
        </div>
        <h1 class="hero-title">Choisissez un nouveau<br>mot de passe.</h1>
        <p class="hero-desc">
          Votre nouveau mot de passe doit contenir au moins 8 caractères. Privilégiez un mélange de lettres, chiffres et symboles pour plus de sécurité.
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
        <a href="home.php?page=home" class="logo-mobile">
          <svg width="24" height="24" viewBox="0 0 26 26" fill="none">
            <circle cx="7" cy="19" r="4" stroke="#d97706" stroke-width="1.6"/>
            <circle cx="19" cy="7" r="4" stroke="#052e16" stroke-width="1.6"/>
            <path d="M10 16 C13 13 13 13 16 10" stroke="#d97706" stroke-width="1.6" stroke-linecap="round"/>
          </svg>
          Real Portage
        </a>

        <div class="form-eyebrow">Réinitialisation</div>
        <h2 class="form-title">Nouveau mot de passe</h2>
        <p class="form-subtitle">Choisissez un mot de passe fort que vous n'utilisez pas ailleurs.</p>

        <!-- Formulaire -->
        <form id="resetForm">

          <div class="field">
            <label for="password">Nouveau mot de passe</label>
            <div class="field-relative">
              <input type="password" id="password" name="password" placeholder="••••••••" required minlength="8" autocomplete="new-password">
              <button type="button" class="toggle-password" id="togglePwd" aria-label="Afficher le mot de passe">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                  <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/>
                  <circle cx="12" cy="12" r="3"/>
                </svg>
              </button>
            </div>
            <!-- indicateur de force -->
            <div class="strength-bar" id="strengthBar">
              <span id="s1"></span>
              <span id="s2"></span>
              <span id="s3"></span>
              <span id="s4"></span>
            </div>
            <div class="strength-label" id="strengthLabel"></div>
          </div>

          <div class="field">
            <label for="password2">Confirmer le mot de passe</label>
            <div class="field-relative">
              <input type="password" id="password2" name="password2" placeholder="••••••••" required minlength="8" autocomplete="new-password">
              <button type="button" class="toggle-password" id="togglePwd2" aria-label="Afficher le mot de passe">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                  <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/>
                  <circle cx="12" cy="12" r="3"/>
                </svg>
              </button>
            </div>
          </div>

          <div id="formMsg" class="form-msg"></div>

          <button type="submit" class="btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            Enregistrer le nouveau mot de passe
          </button>
        </form>

        <!-- Confirmation (affichée après envoi) -->
        <div class="confirm-box" id="confirmBox">
          <svg class="confirm-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
          </svg>
          <h3>Mot de passe mis à jour !</h3>
          <p>Votre mot de passe a bien été modifié. Vous pouvez maintenant vous connecter avec vos nouveaux identifiants.</p>
        </div>

        <p class="back-link">
          <a href="login.php?page=login">← Retour à la connexion</a>
        </p>
      </div>
    </div>

  </div>

  <script>
    // Afficher / masquer les mots de passe
    function setupToggle(btnId, inputId) {
      document.getElementById(btnId).addEventListener('click', () => {
        const input = document.getElementById(inputId);
        input.type = input.type === 'password' ? 'text' : 'password';
      });
    }
    setupToggle('togglePwd',  'password');
    setupToggle('togglePwd2', 'password2');

    // Indicateur de force
    const pwdInput      = document.getElementById('password');
    const bars          = [document.getElementById('s1'), document.getElementById('s2'), document.getElementById('s3'), document.getElementById('s4')];
    const strengthLabel = document.getElementById('strengthLabel');

    function getStrength(pwd) {
      let score = 0;
      if (pwd.length >= 8)  score++;
      if (pwd.length >= 12) score++;
      if (/[A-Z]/.test(pwd) && /[a-z]/.test(pwd)) score++;
      if (/[0-9]/.test(pwd)) score++;
      if (/[^A-Za-z0-9]/.test(pwd)) score++;
      return Math.min(score, 4);
    }

    const labels = ['', 'Faible', 'Moyen', 'Fort', 'Très fort'];
    const classes = ['', 'weak', 'medium', 'strong', 'strong'];

    pwdInput.addEventListener('input', () => {
      const score = getStrength(pwdInput.value);
      bars.forEach((bar, i) => {
        bar.className = '';
        if (i < score) bar.classList.add(i < 1 ? 'weak' : i < 2 ? 'medium' : 'strong');
      });
      strengthLabel.textContent = pwdInput.value ? labels[score] : '';
      strengthLabel.style.color = score <= 1 ? '#ef4444' : score === 2 ? '#f59e0b' : '#16a34a';
    });

    // Soumission
    const form       = document.getElementById('resetForm');
    const formMsg    = document.getElementById('formMsg');
    const confirmBox = document.getElementById('confirmBox');

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const p1 = document.getElementById('password').value;
      const p2 = document.getElementById('password2').value;

      if (p1 !== p2) {
        formMsg.textContent = 'Les mots de passe ne correspondent pas.';
        formMsg.classList.add('error');
        formMsg.classList.remove('success');
        return;
      }

      form.style.display = 'none';
      confirmBox.classList.add('visible');
    });
  </script>
</body>
</html>
