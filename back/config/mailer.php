<?php
// back/config/mailer.php
// Nécessite : composer require phpmailer/phpmailer

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Envoie un email en utilisant la configuration stockée en base (table parametres_mail).
 * En local, ces paramètres pointent vers Mailpit (aucune authentification nécessaire).
 * En production, il suffit de changer les valeurs en base — ce code ne change pas.
 *
 * @param string $destinataireEmail
 * @param string $destinataireNom
 * @param string $sujet
 * @param string $corpsHtml
 * @return bool true si l'email a été envoyé (ou intercepté par Mailpit), false sinon
 */
function envoyerEmail(PDO $pdo, string $destinataireEmail, string $destinataireNom, string $sujet, string $corpsHtml): bool
{
    // Récupération des paramètres SMTP depuis la BDD
    $stmt = $pdo->query("SELECT cle, valeur FROM parametres_mail");
    $params = [];
    foreach ($stmt->fetchAll() as $row) {
        $params[$row['cle']] = $row['valeur'];
    }

    $mail = new PHPMailer(true);

    try {
        // --- Configuration serveur ---
        $mail->isSMTP();
        $mail->Host = $params['smtp_host'] ?? '127.0.0.1';
        $mail->Port = (int) ($params['smtp_port'] ?? 1025);

        // Mailpit n'a pas besoin d'authentification ni de chiffrement en local.
        // En prod, smtp_user/smtp_pass/smtp_secure seront renseignés en base.
        if (!empty($params['smtp_user'])) {
            $mail->SMTPAuth = true;
            $mail->Username = $params['smtp_user'];
            $mail->Password = $params['smtp_pass'] ?? '';
        } else {
            $mail->SMTPAuth = false;
        }

        if (!empty($params['smtp_secure'])) {
            $mail->SMTPSecure = $params['smtp_secure']; // 'tls' ou 'ssl'
        }

        // --- Expéditeur / destinataire ---
        $mail->setFrom(
            $params['smtp_from_email'] ?? 'no-reply@realportage.fr',
            $params['smtp_from_name'] ?? 'Real Portage'
        );
        $mail->addAddress($destinataireEmail, $destinataireNom);

        // --- Contenu ---
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = $sujet;
        $mail->Body = $corpsHtml;
        $mail->AltBody = strip_tags($corpsHtml);

        $mail->send();
        return true;
    } catch (Exception $e) {
        // En dev, tu peux décommenter la ligne suivante pour voir l'erreur exacte :
        // error_log("Erreur envoi email : " . $mail->ErrorInfo);
        return false;
    }
}