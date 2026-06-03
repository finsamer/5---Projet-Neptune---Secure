<?php
// includes/error.php

if (isset($_GET['error'])) {
    $error_message = htmlspecialchars($_GET['error']);
} else {
    $error_message = "An unknown error occurred.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur - Hotel Neptune</title>
    <link rel="stylesheet" href="../public/css/index.css">
    <script>
        setTimeout(function() {
            window.location.href = '../public/index.php';
        }, 10000);
    </script>
</head>
<body>
<div class="error-container">
    <h1>Nous sommes désolés</h1>
    <p><?= $error_message ?></p>
    <p>Vous allez être redirigé vers l'accueil dans 10 secondes.</p>
</div>
</body>
</html>