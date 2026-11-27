<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="flex items-center justify-center h-screen bg-gray-100">

    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-2xl font-bold mb-4">Vérification OTP</h2>
        <form action="verify_otp.php" method="POST">
            <input type="text" name="otp" class="border p-2 rounded w-full mb-4" placeholder="Entrez votre OTP" required>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Valider</button>
        </form>
    </div>

</body>
</html>
