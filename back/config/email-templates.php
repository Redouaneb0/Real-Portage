<?php
// back/config/email-templates.php
// Templates d'email avec styles INLINE (obligatoire pour la compatibilité Gmail/Outlook/etc.)

/**
 * Génère le corps HTML de l'email de réinitialisation de mot de passe.
 */
function templateResetPassword(string $lienReset): string
{
    return '
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f5f4; padding: 40px 0;">
      <tr>
        <td align="center">
          <table role="presentation" width="480" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:16px; overflow:hidden; font-family: Arial, sans-serif;">

            <!-- Bandeau haut -->
            <tr>
              <td style="background-color:#172554; padding: 32px 40px;">
                <span style="font-size:20px; font-weight:bold; color:#ffffff;">Real Portage</span>
              </td>
            </tr>

            <!-- Contenu -->
            <tr>
              <td style="padding: 40px;">
                <div style="font-size:11px; letter-spacing:1px; text-transform:uppercase; color:#d97706; font-weight:bold; margin-bottom:12px;">
                  Sécurité du compte
                </div>
                <h1 style="font-size:22px; color:#052e16; margin:0 0 16px 0;">
                  Réinitialisation de votre mot de passe
                </h1>
                <p style="font-size:14px; line-height:1.6; color:#44403c; margin:0 0 24px 0;">
                  Vous avez demandé à réinitialiser votre mot de passe sur Real Portage. Cliquez sur le bouton ci-dessous pour créer un nouveau mot de passe. Ce lien est valable <strong>30 minutes</strong>.
                </p>

                <!-- Bouton -->
                <table role="presentation" cellpadding="0" cellspacing="0">
                  <tr>
                    <td style="border-radius:9999px; background-color:#d97706;">
                      <a href="' . htmlspecialchars($lienReset) . '"
                         style="display:inline-block; padding:14px 32px; font-size:14px; font-weight:bold; color:#ffffff; text-decoration:none; border-radius:9999px;">
                        Réinitialiser mon mot de passe
                      </a>
                    </td>
                  </tr>
                </table>

                <p style="font-size:12px; line-height:1.6; color:#a8a29e; margin:32px 0 0 0;">
                  Si le bouton ne fonctionne pas, copiez-collez ce lien dans votre navigateur :<br>
                  <a href="' . htmlspecialchars($lienReset) . '" style="color:#d97706; word-break:break-all;">' . htmlspecialchars($lienReset) . '</a>
                </p>

                <p style="font-size:12px; line-height:1.6; color:#a8a29e; margin:16px 0 0 0;">
                  Si vous n\'êtes pas à l\'origine de cette demande, ignorez cet email — votre mot de passe restera inchangé.
                </p>
              </td>
            </tr>

            <!-- Pied de page -->
            <tr>
              <td style="background-color:#f5f5f4; padding: 24px 40px; text-align:center;">
                <span style="font-size:11px; color:#a8a29e;">Real Portage — Portage salarial en Picardie</span>
              </td>
            </tr>

          </table>
        </td>
      </tr>
    </table>
    ';
}