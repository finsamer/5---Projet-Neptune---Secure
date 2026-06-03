<?php session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos de nous - Hotel Neptune</title>
    <link rel="icon" href="image/logo_Neptune.png" type="png" alt="Icone Hotel Neptune">
    <link rel="stylesheet" href="css/index.css">
</head>
<body class="body">
<header class="header">
    <img src="../public/image/logo_Neptune.png" alt="Hotel Neptune Logo" class="logo">
    <h1 class="title">À propos de nous</h1>
    <nav class="nav">
        <ul class="nav-list">
            <li class="nav-item"><a class="nav-link" href="index.php" >Accueil</a></li>
            <li class="nav-item"><a class="nav-link" href="../includes/rooms.php">Les chambres</a></li>
            <li class="nav-item"><a class="nav-link" href="../includes/reservation.php">Réservation</a></li>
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
    <h2 class="subtitle">Notre histoire</h2>
    <section class="about">
        <p>L’Hôtel Neptune fût fondé en 60 avant Jésus-Christ, sous l’initiative du renommé Jules César qui souhaita alors rendre honneur au Dieu Neptune, qui donne son nom à notre renommé établissement, la petite île d'Anticythère, fût choisie pour sa proximité avec la mer Méditerranée, fief présumé dudit Dieu selon la religion de la Rome Antique.</p>
        <br>
        <p>Les travaux commencèrent alors au niveau du port de la ville, afin de pouvoir transporter les matériaux par la mer.</p>
        <p>Les travaux furent néanmoins rendus compliqués à cause de la nature marécageuse des sols, rendant la pratique du BTP assez délicate. Les meilleurs ingénieurs du monde furent convoqués afin de rendre possible de miracle d’architecture, on raconte même que Gustave Eiffel s’y est rendu pour aider grâce à une machine à remonter le temps dont on a aujourd’hui perdu la trace.</p>
        <br>
        <p>Cependant, Jules César ne vit jamais la fin des travaux, qui furent terminés en 43 avant Jésus Christ, un an après l’assassinat de l’Empereur, comme on dit par chez moi : pas de bol.</p>
        <p>15 ans après son inauguration, l’hôtel menaça de s’effondrer à la suite du séisme de Fukushima, mais fût vite rénové par Superman et Arnold Schwarzenegger, c’est d’ailleurs le haut niveau de radiation qui a donné ses pouvoirs à Superman.</p>
        <br>
        <p>Après cela, l’hôtel resta prospère durant des années, avec des directeurs de prestige comme Michael Jackson ou encore Christophe Colomb. Jusqu’à la seconde guerre mondiale, où l’hôtel fut bombardé par les Allemands et dut alors être entièrement reconstruit. Donnant alors à notre établissement de prestige l’aspect extérieur qu’on lui connaît aujourd’hui.</p>
    </section>
</main>
<footer class="footer-relative">
    <p class="footer-text">&copy; 2024 Hotel Neptune. Tous droits réservés.</p>
</footer>
</body>
</html>