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

// Vérifier si l'OTP a été soumis
if (!isset($_POST['otp']) || empty($_POST['otp'])) {
    die("Veuillez entrer un code OTP.");
}

$otp1 = trim($_POST['otp']); // Nettoyer l'entrée utilisateur

// Vérifier si l'OTP existe et s'il est encore valide (non expiré)
$sql = "SELECT * FROM otp_codes WHERE otp_code = ? AND expires_at >= NOW() ORDER BY created_at DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $otp1);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // OTP valide et non expiré, redirection vers la page de succès
    header("Location: success.php");
    exit();
} else {
    // OTP invalide ou expiré
    echo "<div style='text-align: center; margin-top: 50px; font-family: Arial, sans-serif;'>
            <p style='color: red; font-size: 18px;'>Code OTP incorrect ou expiré.</p>
            <a href='index.php' style='display: inline-block; padding: 10px 20px; background: #007BFF; color: white; text-decoration: none; border-radius: 5px;'>Retour</a>
          </div>";
}

$stmt->close();
$conn->close();
?>
