<?php
namespace App\Helpers;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class MailHelper {

    /** Guarda el último error para diagnóstico */
    public static $lastError = '';

    /**
     * Envía un correo electrónico usando PHPMailer
     *
     * @param string $to      Correo del destinatario
     * @param string $subject Asunto del correo
     * @param string $body    Cuerpo del correo (HTML)
     * @return bool True si se envió correctamente, False en caso contrario
     */
    public static function sendMail($to, $subject, $body) {
        $mail = new PHPMailer(true);

        try {
            // Nivel de debug: 0=ninguno, 2=servidor (solo en desarrollo)
            $mail->SMTPDebug  = 0;
            $mail->Debugoutput = function($str, $level) {
                error_log("PHPMailer [$level]: $str");
            };

            // Configuración del servidor SMTP
            $mail->isSMTP();
            $mail->Host       = \SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = \SMTP_USER;
            $mail->Password   = \SMTP_PASS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // 'ssl' para puerto 465
            $mail->Port       = \SMTP_PORT;

            // Tiempo de espera (segundos)
            $mail->Timeout    = 30;

            // Remitente 
            $mail->setFrom(\MAIL_FROM, \MAIL_FROM_NAME);
            $mail->addAddress($to);

            // Contenido
            $mail->isHTML(true);
            $mail->CharSet = PHPMailer::CHARSET_UTF8;
            $mail->Encoding = PHPMailer::ENCODING_BASE64;
            $mail->Subject = $subject;
            $siteUrl = defined('APP_URL') ? APP_URL : '#';
            $safeSiteUrl = htmlspecialchars($siteUrl, ENT_QUOTES, 'UTF-8');
            $returnLink = "<div style='max-width:600px;margin:0 auto;padding:16px 20px;text-align:center;font-family:Arial,sans-serif;'><a href='{$safeSiteUrl}' style='color:#0a3a78;font-size:14px;font-weight:600;text-decoration:none;'>Volver a la página de AECAUM</a></div>";
            $mail->Body    = $body . $returnLink;
            $mail->AltBody = strip_tags($body . '<p>Volver a la página de AECAUM: ' . $safeSiteUrl . '</p>'); // versión texto plano como fallback

            $mail->send();
            self::$lastError = '';
            return true;

        } catch (Exception $e) {
            self::$lastError = $mail->ErrorInfo;
            error_log("MailHelper — Error al enviar correo a [{$to}]: " . $mail->ErrorInfo);
            return false;
        }
    }
}

