<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function sendOtpEmail($email, $otp) {
    $mail = new PHPMailer(true);

    try {
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'monkeydarnold076@gmail.com'; // Remplace par ton email
        $mail->Password   = 'ghki dcsr tqnr eryb'; // Remplace par ton mot de passe d'application
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('monkeydarnold076@gmail.com', 'Vérification OTP');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Votre code OTP';
        $mail->CharSet = 'UTF-8';
        $mail->Body    = "<p>Bonjour,</p><p>Votre code OTP est : <strong>$otp</strong></p><p>Ce code est valide pendant 5 minutes.</p>";
        $mail->AltBody = "Votre code OTP est : $otp. Il est valide pendant 5 minutes.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return "Erreur lors de l'envoi de l'email : {$mail->ErrorInfo}";
    }
}
?>
