<?php
session_start();
require_once 'db/Dao.php';
require_once 'db/UserDao.php';
require_once 'db/RoomsDao.php';
require_once 'db/ReservationDao.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$userDao = new \db\UserDao();
$reservationDao = new \db\ReservationDao();
$roomsDao = new \db\RoomsDao();

$user = $userDao->getUsersByID($user_id);
$reservations = $reservationDao->getReservationsByUserID($user_id);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Hotel Neptune</title>
    <link rel="icon" href="../public/image/logo_Neptune.png" type="png" alt="Icone Hotel Neptune">
    <link rel="stylesheet" href="../public/css/index.css">
</head>
<body class="body">
<header class="header">
    <img src="../public/image/logo_Neptune.png" alt="Hotel Neptune Logo" class="logo">
    <h1 class="title">Profile</h1>
    <nav class="nav">
        <ul class="nav-list">
            <li class="nav-item"><a href="../public/index.php" class="nav-link">Accueil</a></li>
            <li class="nav-item"><a href="rooms.php" class="nav-link">Les chambres</a></li>
            <li class="nav-item"><a href="reservation.php" class="nav-link">Réservation</a></li>
            <li class="nav-item"><a href="../public/about.php" class="nav-link">À propos de nous</a></li>
            <li class="nav-item"><a href="logout.php" class="nav-link">Déconnexion</a></li>
        </ul>
    </nav>
</header>
<main class="main">
    <div class="profile-container">
        <h2 class="subtitle">Informations du profil</h2>
        <p><strong>Nom:</strong> <?= htmlspecialchars($user->lastname) ?></p>
        <p><strong>Prénom:</strong> <?= htmlspecialchars($user->firstname) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user->email) ?></p>
        <p><strong>Téléphone:</strong> <?= htmlspecialchars($user->tel) ?></p>
        <p><strong>Adresse:</strong> <?= htmlspecialchars($user->address) ?></p>
        <p><strong>Ville:</strong> <?= htmlspecialchars($user->city) ?></p>
        <p><strong>Code postal:</strong> <?= htmlspecialchars($user->postal_code) ?></p>
        <p><strong>Pays:</strong> <?= htmlspecialchars($user->country) ?></p>
    </div>

    <div class="reservation-container">
        <h2 class="subtitle">Historique des réservations</h2>
        <?php if (empty($reservations)): ?>
            <p>Aucune réservation trouvée.</p>
        <?php else: ?>
            <table>
                <thead>
                <tr>
                    <th>Chambre</th>
                    <th>Date de début</th>
                    <th>Date de fin</th>
                    <th>Statut</th>
                    <th>Facture</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($reservations as $reservation): ?>
                    <?php $room = $roomsDao->getRoomsByID($reservation->room_id); ?>
                    <tr>
                        <td><?= htmlspecialchars($room->category) ?></td>
                        <td><?= htmlspecialchars($reservation->checkin_date) ?></td>
                        <td><?= htmlspecialchars($reservation->checkout_date) ?></td>
                        <td><?= htmlspecialchars($reservation->status) ?></td>
                        <td><a href="generate_invoice.php?reservation_id=<?= htmlspecialchars($reservation->id) ?>" target="_blank" title="Télécharger la facture">📄 Télécharger </a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <div class="delete-account-container">
        <h2 class="subtitle">Supprimer le compte</h2>
        <form id="delete-account-form" action="delete_account.php" method="POST">
            <label for="password">Mot de passe:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit" class="delete-button">Supprimer le compte</button>
        </form>
    </div>
</main>
<footer class="footer-relative">
    <p class="footer-text">&copy; 2024 Hotel Neptune. Tous droits réservés.</p>
</footer>
</body>
</html>