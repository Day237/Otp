<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "otp";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Erreur de connexion à la base de données: " . $conn->connect_error);
}

// Simuler un utilisateur connecté (à remplacer par ton système d'authentification)
$email = $_SESSION['email'] ?? 'test@example.com';

if (!$email) {
    die("Erreur : aucun utilisateur connecté.");
}

// Vérifier si un OTP a été généré il y a moins de 30 secondes
$sql_check = "SELECT created_at FROM otp_codes WHERE email = ? AND created_at >= NOW() - INTERVAL 30 SECOND";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("s", $email);
$stmt_check->execute();
$result = $stmt_check->get_result();
$stmt_check->close();

if ($result->num_rows > 0) {
    die("Un OTP a déjà été généré récemment. Attendez avant d'en générer un nouveau.");
}

// Générer un nouvel OTP
$otp = rand(100000, 999999);
$_SESSION['otp'] = $otp; // Stocker temporairement pour test

// Définir l'expiration (5 minutes après la création)
$expires_at = date("Y-m-d H:i:s", strtotime("+5 minutes"));

// Insérer ou mettre à jour l'OTP de l'utilisateur
$sql = "INSERT INTO otp_codes (email, otp_code, created_at, expires_at) 
        VALUES (?, ?, NOW(), ?)
        ON DUPLICATE KEY UPDATE 
        otp_code = VALUES(otp_code), created_at = NOW(), expires_at = VALUES(expires_at)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $email, $otp, $expires_at);
$stmt->execute();
$stmt->close();
$conn->close();

echo "Votre OTP est : " . $otp;
?>
