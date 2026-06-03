<?php
// Démarrer la session
session_start();

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.php'); // Redirige vers la page login si accès refusé
    exit();
}
require_once '../includes/db/UserDao.php';
require_once '../includes/db/ReservationDao.php';
$dao = new \db\ReservationDao();
$userDao= new \db\UserDao();


$totalRevenue = $dao->getTotalRevenue();
$totalReservations = $dao->getTotalReservations();
$reservations = $dao->getReservations();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Hotel Neptune</title>
    <link rel="stylesheet" href="../public/css/index.css">
    <link rel="icon" href="../public/image/logo_Neptune.png" type="png" alt="Icone Hotel Neptune">

    <script>
        function toggleDetails(id) {
            var details = document.getElementById('details-' + id);
            if (details.style.display === 'none') {
                details.style.display = 'block';
            } else {
                details.style.display = 'none';
            }
        }
    </script>
</head>
<body class="admin">
<header class="admin_header">
    <h1>Espace Administration</h1>
    <nav>
        <a href="../includes/logout.php" class="nav-link">Se déconnecter</a>
    </nav>
</header>
<main class="main_admin">
    <section class="stat">
        <h2>Statistiques</h2>
        <ul>
            <li>Chiffre d'affaires : <?= htmlspecialchars($totalRevenue) ?> €</li>
            <li>Nombre de réservations : <?= htmlspecialchars($totalReservations) ?></li>
            <li>Détails des réservations :</li>
            <ul>
                <?php foreach ($reservations as $reservation): ?>
                    <?php $user = $userDao->getUsersByID($reservation->user_id); ?>
                    <li>
                        <a href="javascript:void(0);" onclick="toggleDetails(<?= htmlspecialchars($reservation->id) ?>)">
                            Réservation #<?= htmlspecialchars($reservation->id) ?> - <?= htmlspecialchars($user->lastname) ?>
                        </a>
                        <div class="display_res" id="details-<?= htmlspecialchars($reservation->id) ?>">
                            <table>
                                <thead>
                                <tr>
                                    <th>Nom du Client</th>
                                    <th>Prénom du Client</th>
                                    <th>Date d'arrivée</th>
                                    <th>Date de départ</th>
                                    <th>Chambre</th>
                                    <th>Nombre d'adultes</th>
                                    <th>Nombre d'étudiants</th>
                                    <th>Nombre d'enfants</th>
                                    <th>Prix</th>
                                    <th>Statut</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td><?= htmlspecialchars($user->lastname) ?></td>
                                    <td><?= htmlspecialchars($user->firstname) ?></td>
                                    <td><?= htmlspecialchars($reservation->checkin_date) ?></td>
                                    <td><?= htmlspecialchars($reservation->checkout_date) ?></td>
                                    <td><?= htmlspecialchars($reservation->room_id) ?></td>
                                    <td><?= htmlspecialchars($reservation->nb_adults) ?></td>
                                    <td><?= htmlspecialchars($reservation->nb_students) ?></td>
                                    <td><?= htmlspecialchars($reservation->nb_children) ?></td>
                                    <td><?= htmlspecialchars($reservation->pricetol) ?> €</td>
                                    <td><?= htmlspecialchars($reservation->status) ?></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </ul>
    </section>
    <section class="gestion_rooms">
        <h2>Gestion des chambres</h2>
        <a href="add_room.php" class="nav-link">Ajouter une chambre</a>
        <a href="edit_room.php" class="nav-link">Modifier une chambre</a>
        <a href="delete_room.php" class="nav-link">Supprimer une chambre</a>
    </section>
    <section class="gestion_users">
        <h2>Gestion des utilisateurs</h2>
        <a href="add_user.php" class="nav-link">Ajouter un utilisateur</a>
        <a href="edit_user.php" class="nav-link">Modifier un utilisateur</a>
        <a href="delete_user.php" class="nav-link">Supprimer un utilisateur</a>
    </section>

</main>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const navLinks = document.querySelectorAll('.nav-link');

        navLinks.forEach(link => {
            link.addEventListener('mouseover', function() {
                this.style.transition = 'all 0.5s ease';
                this.style.color = '#91640F';
                this.style.backgroundColor = '#d7a269';
            });

            link.addEventListener('mouseout', function() {
                this.style.transition = 'all 0.5s ease';
                this.style.color = '#757575';
                this.style.backgroundColor = 'transparent';
            });
        });
    });

    function toggleDetails(id) {
        var details = document.getElementById('details-' + id);
        if (details.style.display === 'none' || details.style.display === '') {
            details.style.display = 'block';
        } else {
            details.style.display = 'none';
        }
    }

</script>
</body>
</html>