<?php
require __DIR__ . '/../back/config/database.php';
require __DIR__ . '/../back/config/auth.php';

if (estConnecte()) {
    redirigerVers('home');
}

$emailEnvoye = false;
$lienDebug   = null; // Affiché uniquement en local, tant qu'aucun envoi d'email réel n'est configuré.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // On ne révèle jamais si l'email existe ou non : le message de succès est le même dans tous les cas.
        if ($user) {
            $token     = bin2hex(random_bytes(32));
            $expiresAt = date('Y-m-d H:i:s', strtotime('+30 minutes'));

            $stmt = $pdo->prepare(
                'INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)'
            );
            $stmt->execute([$user['id'], $token, $expiresAt]);

            $lienReset = sprintf(
                '%s://%s%s?page=reset-password&token=%s',
                (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http',
                $_SERVER['HTTP_HOST'],
                strtok($_SERVER['REQUEST_URI'], '?'),
                $token
            );

            // TODO : remplacer par un vrai envoi d'email (SMTP / PHPMailer) avant mise en production.
            // En local sans serveur mail configuré, le lien est affiché directement sur la page pour pouvoir tester le flux.
            @mail($email, 'Réinitialisation de votre mot de passe — Real Portage',
                "Bonjour,\n\nCliquez sur ce lien pour réinitialiser votre mot de passe (valable 30 minutes) :\n{$lienReset}\n\nSi vous n'êtes pas à l'origine de cette demande, ignorez cet email.");

            $lienDebug = $lienReset;
        }
    }

    $emailEnvoye = true;
}
?>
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
      <a href="?page=home" class="hero-logo">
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
        <a href="?page=home" class="logo-mobile">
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
        <form id="passwordForm" method="post" action="?page=password" style="<?= $emailEnvoye ? 'display:none' : '' ?>">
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
        <div class="confirm-box<?= $emailEnvoye ? ' visible' : '' ?>" id="confirmBox">
          <svg class="confirm-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
          </svg>
          <h3>Email envoyé !</h3>
          <p>Si un compte est associé à cette adresse, vous recevrez un email dans quelques instants. Pensez à vérifier vos spams.</p>
          <?php if ($lienDebug): ?>
            <p style="font-size:.75rem;color:#a8a29e;border-top:1px solid rgba(217,119,6,.25);padding-top:.75rem;">
              Mode local (pas d'email réel envoyé) — lien de test :<br>
              <a href="<?= htmlspecialchars($lienDebug) ?>" style="color:#d97706;word-break:break-all;"><?= htmlspecialchars($lienDebug) ?></a>
            </p>
          <?php endif; ?>
        </div>

        <p class="back-link">
          Vous vous souvenez de votre mot de passe ?
          <a href="?page=login">Se connecter</a>
        </p>
      </div>
    </div>

  </div>
</body>
</html>