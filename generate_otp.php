<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "otp";

require 'send_otp_email.php';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Erreur de connexion à la base de données: " . $conn->connect_error);
}

$email = "aimanebello100@gmail.com"; // Remplacez ceci par l'email de l'utilisateur

// Vérifier si un OTP existe déjà et n'a pas expiré
$sql = "SELECT otp_code FROM otp_codes WHERE email = ? AND expires_at >= NOW() LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "Un OTP est déjà actif. Veuillez vérifier votre email.";
} else {
    // Génération d'un nouvel OTP
    $otp = strval(rand(100000, 999999));
    $expires_at = date("Y-m-d H:i:s", strtotime("+3 minutes"));

    // Mettre à jour ou insérer un OTP
    $sql = "INSERT INTO otp_codes (email, otp_code, created_at, expires_at) 
            VALUES (?, ?, NOW(), ?) ON DUPLICATE KEY UPDATE otp_code = VALUES(otp_code), created_at = NOW(), expires_at = VALUES(expires_at)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $email, $otp, $expires_at);
    
    if ($stmt->execute()) {
        echo "Votre nouveau code OTP est : " . $otp;
    } else {
        echo "Erreur lors de la génération de l'OTP.";
    }
    if ($stmt->execute()) {
        // Envoi de l'OTP par email
        if (sendOtpEmail($email, $otp)) {
            echo "Votre code OTP a été envoyé à votre email.";
        } else {
            echo "Erreur lors de l'envoi de l'email OTP.";
        }
    } else {
        echo "Erreur lors de la génération de l'OTP.";
    }
}

$stmt->close();
$conn->close();
?>
