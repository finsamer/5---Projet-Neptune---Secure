<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db/RoomsDao.php';
require_once 'db/Rooms.php';

use db\RoomsDao;

$roomDao = new RoomsDao();
$rooms = $roomDao->getRooms();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Les chambres - Hôtel Neptune</title>
    <link rel="icon" href="../public/image/logo_Neptune.png" type="png" alt="Icone Hotel Neptune">
    <link rel="stylesheet" href="../public/css/index.css">
    <script src="../public/js/carousel.js" defer></script>
    <script src="https://kit.fontawesome.com/c5946a0388.js" crossorigin="anonymous"></script>
</head>
<body class="body">
<header class="header">
    <img src="../public/image/logo_Neptune.png" alt="Hotel Neptune Logo" class="logo">
    <h1 class="title">Nos Chambres</h1>
    <nav class="nav">
        <ul class="nav-list">
            <li class="nav-item"><a href="../public/index.php" class="nav-link">Accueil</a></li>
            <li class="nav-item"><a href="reservation.php" class="nav-link">Réservation</a></li>
            <li class="nav-item"><a href="../public/about.php" class="nav-link">À propos de nous</a></li>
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
    <?php foreach ($rooms as $room): ?>
        <section class="room-category" id="<?= strtolower($room->category) ?>">
            <div class="room-image-container">
                <div class="carousel">
                    <?php if (!empty($room->urlImg1)): ?>
                        <div class="carousel-item active">
                            <img src="<?= htmlspecialchars($room->urlImg1) ?>" alt="Image 1 de <?= htmlspecialchars($room->category) ?>">
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($room->urlImg2)): ?>
                        <div class="carousel-item">
                            <img src="<?= htmlspecialchars($room->urlImg2) ?>" alt="Image 2 de <?= htmlspecialchars($room->category) ?>">
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($room->urlImg3)): ?>
                        <div class="carousel-item">
                            <img src="<?= htmlspecialchars($room->urlImg3) ?>" alt="Image 3 de <?= htmlspecialchars($room->category) ?>">
                        </div>
                    <?php endif; ?>
                    <div class="carousel-controls">
                        <button class="carousel-control prev">&lt;</button>
                        <button class="carousel-control next">&gt;</button>
                    </div>
                </div>
            </div>
            <div class="room-details">
                <h3 class="room-title"><?= htmlspecialchars($room->category) ?></h3>
                <p class="room-description"><?= htmlspecialchars($room->description) ?></p>
                <p class="room-m2"><?= htmlspecialchars($room->superficie) ?> m²</p>
                <p class="room-price">Prix : <?= htmlspecialchars($room->price) ?> €/nuit</p>
                <div class="equipment-icons">
                    <?php if ($room->douche): ?>
                        <div class="equipment-icon" data-tooltip="Douche">
                            <i class="fas fa-shower"></i>
                        </div>
                    <?php endif; ?>
                    <?php if ($room->baignoire): ?>
                        <div class="equipment-icon" data-tooltip="Baignoire">
                            <i class="fas fa-bath"></i>
                        </div>
                    <?php endif; ?>
                    <?php if ($room->piscine): ?>
                        <div class="equipment-icon" data-tooltip="Piscine">
                            <i class="fas fa-swimming-pool"></i>
                        </div>
                    <?php endif; ?>
                    <?php if ($room->cuisine): ?>
                        <div class="equipment-icon" data-tooltip="Cuisine">
                            <i class="fas fa-concierge-bell"></i>
                        </div>
                    <?php endif; ?>
                    <?php if ($room->jacuzzi): ?>
                        <div class="equipment-icon" data-tooltip="Jacuzzi">
                            <i class="fas fa-hot-tub"></i>
                        </div>
                    <?php endif; ?>
                    <?php if ($room->tv): ?>
                        <div class="equipment-icon" data-tooltip="TV">
                            <i class="fas fa-tv"></i>
                        </div>
                    <?php endif; ?>
                    <?php if ($room->salon): ?>
                        <div class="equipment-icon" data-tooltip="Salon">
                            <i class="fas fa-couch"></i>
                        </div>
                    <?php endif; ?>
                    <?php if ($room->terrasse): ?>
                        <div class="equipment-icon" data-tooltip="Terrasse">
                            <i class="fas fa-umbrella-beach"></i>
                        </div>
                    <?php endif; ?>
                    <?php if ($room->wifi): ?>
                        <div class="equipment-icon" data-tooltip="Wifi">
                            <i class="fas fa-wifi"></i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endforeach; ?>
</main>
<footer class="footer-relative">
    <p class="footer-text">&copy; 2024 Hotel Neptune. Tous droits réservés.</p>
</footer>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const carousels = document.querySelectorAll('.carousel');

        carousels.forEach(carousel => {
            const items = carousel.querySelectorAll('.carousel-item');
            const nextButton = carousel.querySelector('.carousel-control.next');
            const prevButton = carousel.querySelector('.carousel-control.prev');
            let currentIndex = 0;

            function showItem(index) {
                items.forEach((item, i) => {
                    item.classList.remove('active', 'next', 'prev');
                    if (i === index) {
                        item.classList.add('active');
                    } else if (i === (index - 1 + items.length) % items.length) {
                        item.classList.add('prev');
                    } else if (i === (index + 1) % items.length) {
                        item.classList.add('next');
                    }
                });
            }

            nextButton.addEventListener('click', function() {
                currentIndex = (currentIndex + 1) % items.length;
                showItem(currentIndex);
            });

            prevButton.addEventListener('click', function() {
                currentIndex = (currentIndex - 1 + items.length) % items.length;
                showItem(currentIndex);
            });

            showItem(currentIndex);
        });
    });

</script>
</body>
</html>