<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script>
        function requestOTP() {
            fetch('generate_otp.php')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('otpMessage').innerText = data; // Affiche l’OTP
                })
                .catch(error => console.error('Erreur:', error));
        }
    </script>
</head>
<body class="flex items-center justify-center h-screen bg-gray-100">

    <div class="bg-white p-6 rounded-lg shadow-lg w-80">
        <h2 class="text-2xl font-bold mb-4 text-center">Vérification OTP</h2>

        <!-- Zone d'affichage de l'OTP -->
        <p id="otpMessage" class="text-lg text-red-500 font-semibold text-center mb-4"></p>

        <!-- Bouton pour demander un OTP -->
        <button onclick="requestOTP()" class="bg-green-500 text-white px-4 py-2 rounded w-full mb-4">
            Demander un OTP
        </button>

        <!-- Formulaire de vérification -->
        <form action="verify_otp.php" method="POST">
            <input type="text" name="otp" class="border p-2 rounded w-full mb-4" placeholder="Entrez votre OTP" required>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded w-full">
                Valider
            </button>
        </form>
    </div>

</body>
</html>
