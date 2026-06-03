<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Neptune</title>
    <link rel="icon" href="image/logo_Neptune.png" type="png" alt="Icone Hotel Neptune">
    <link rel="stylesheet" href="css/index.css">
    <script src="js/index.js" defer></script>
</head>
<body class="body">
<header class="header">
    <img src="image/logo_Neptune.png" alt="Hotel Neptune Logo" class="logo">
    <h1 class="title">Bienvenue à l'Hôtel Neptune</h1>
    <nav class="nav">
        <ul class="nav-list">
            <li class="nav-item"><a href="../includes/rooms.php" class="nav-link">Chambres</a></li>
            <li class="nav-item"><a href="../includes/reservation.php" class="nav-link">Réservations</a></li>
            <li class="nav-item"><a href="about.php" class="nav-link">À propos de nous</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li class="nav-item"><a href="../includes/profile.php" class="nav-link">Profile</a></li>
            <?php else: ?>
                <li class="nav-item"><a href="../includes/login.php" class="nav-link">Connexion</a></li>
                <li class="nav-item"><a href="../includes/register.php" class="nav-link">Inscription</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<main class="main">
    <h2 class="subtitle">Accueil</h2>
    <p class="welcome-text">Bienvenue sur le site de l'Hotel Neptune. Profitez de votre séjour!</p>
    <p class="welcome-text">Notre hôtel offre une expérience unique avec des chambres confortables, un service exceptionnel et une vue imprenable sur la mer. Que vous soyez ici pour affaires ou pour le plaisir, nous nous engageons à rendre votre séjour inoubliable.</p>
    <p class="welcome-text">Explorez nos différentes catégories de chambres, réservez en ligne et découvrez les nombreuses activités et attractions à proximité. Nous sommes impatients de vous accueillir à l'Hôtel Neptune.</p>
</main>
<footer class="footer">
    <p class="footer-text">&copy; 2024 Hotel Neptune. Tous droits réservés.</p>
</footer>
</body>
</html>