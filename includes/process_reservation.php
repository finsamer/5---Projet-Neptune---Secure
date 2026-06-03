<?php
session_start();
require_once 'db/ReservationDao.php';
require_once 'db/RoomsDao.php';
require_once 'db/Dao.php';

use db\ReservationDao;
use db\RoomsDao;

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: ../includes/login.php');
    exit();
}
/*var_dump($_POST['person-category']);
var_dump($_POST['person-count']);*/

/*$personCategories = $_POST['person-category'];
foreach ($personCategories as $index => $category) {
    $personCounts = $_POST['person-count'];

    // Traitez chaque catégorie de personne et son compte ici
    echo "Catégorie: $category, Nombre: $personCounts[$index]<br>";
}*/


// Vérifier si les données du formulaire sont présentes
if (isset($_POST['date-range'], $_POST['room-category'], $_POST['person-category'], $_POST['person-count'])) {
    $user_id = $_SESSION['user_id'];
    $room_id = $_POST['room-category'];
    $date_range = str_replace(' au ', ' to ', $_POST['date-range']);
    $date_range = explode(' to ', $date_range);
    $checkin_date = $date_range[0];
    $checkout_date = $date_range[1];
    $person_categories = $_POST['person-category'];
    var_dump($person_categories);
    $person_counts = $_POST['person-count'];

    // Initialiser les compteurs de personnes
    $num_children = 0;
    $num_students = 0;
    $num_adults = 0;

    // Parcourir les catégories de personnes et leurs comptes
    foreach ($person_categories as $index => $category) {
        $count = (int)$person_counts[$index];
        if ($category === 'children') {
            $num_children += $count;
        } elseif ($category === 'students') {
            $num_students += $count;
        } elseif ($category === 'adults') {
            $num_adults += $count;
        }
    }

    // Vérifier si au moins une personne est sélectionnée
    if ($num_children + $num_students + $num_adults < 1) {
        header('Location: error.php?error=at_least_one_person');
        exit();
    }

    try {
        // Calculer la somme totale du séjour
        $roomsDao = new RoomsDao();
        $room = $roomsDao->getRoomsByID($room_id);
        if (!$room) {
            throw new Exception('Chambre non trouvée.');
        }
        $price_per_night = $room->price;
        $checkin = new DateTime($checkin_date);
        $checkout = new DateTime($checkout_date);
        $interval = $checkin->diff($checkout);
        $days = $interval->days;

        // Calculer le prix total en fonction du nombre de personnes et des réductions
        $total_price = $days * (
                $num_children * $price_per_night * 0.5 +
                $num_students * $price_per_night * 0.75 +
                $num_adults * $price_per_night
            );

        // Vérifier la disponibilité de la chambre
        $reservationDao = new ReservationDao();
        if ($reservationDao->isRoomAvailable($room_id, $checkin_date, $checkout_date)) {
            // Ajouter la réservation à la base de données
            $reservationDao->addNewReservation($user_id, $room_id, $checkin_date, $checkout_date, $num_children, $num_students, $num_adults, $total_price);

            // Rediriger vers une page de confirmation
            header('Location: ../public/index.php');
        } else {
            throw new Exception('La chambre est déjà réservée pour les dates sélectionnées.');
        }
    } catch (Exception $e) {
        // Rediriger vers la page de réservation avec un message d'erreur
        header('Location: error.php?error=' . $e->getMessage());
    }
} else {
    // Rediriger vers la page de réservation avec un message d'erreur
    header('Location: error.php?error=missing_data');
}
exit();