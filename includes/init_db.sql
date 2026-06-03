CREATE DATABASE IF NOT EXISTS `db_hotel_neptune` DEFAULT CHARACTER SET utf8;
USE `db_hotel_neptune`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `firstname` varchar(255) NOT NULL,
    `lastname` varchar(255) NOT NULL,
    `email` varchar(255) NOT NULL,
    `password` varchar(255) NOT NULL,
    `tel` varchar(255) NOT NULL,
    `address` varchar(255) NOT NULL,
    `city` varchar(255) NOT NULL,
    `postal_code` varchar(255) NOT NULL,
    `country` varchar(255) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

CREATE TABLE IF NOT EXISTS `rooms` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `category` varchar(255) NOT NULL,
    `urlImg1` varchar(255) NOT NULL,
    `urlImg2` varchar(255) NOT NULL,
    `urlImg3` varchar(255) NOT NULL,
    `description` text NOT NULL,
    `price` decimal(10, 2) NOT NULL,
    `douche` tinyint(1) NOT NULL DEFAULT 0,
    `baignoire` tinyint(1) NOT NULL DEFAULT 0,
    `piscine` tinyint(1) NOT NULL DEFAULT 0,
    `cuisine` tinyint(1) NOT NULL DEFAULT 0,
    `jacuzzi` tinyint(1) NOT NULL DEFAULT 0,
    `salon` tinyint(1) NOT NULL DEFAULT 0,
    `terrasse` tinyint(1) NOT NULL DEFAULT 0,
    `wifi` tinyint(1) NOT NULL DEFAULT 1,
    `tv` tinyint(1) NOT NULL DEFAULT 0,
    `superficie` int(11) NOT NULL DEFAULT 25,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

CREATE TABLE IF NOT EXISTS `reservations` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) NOT NULL,
    `room_id` int(11) NOT NULL,
    `checkin_date` date NOT NULL,
    `checkout_date` date NOT NULL,
    `nb_children` int(11) NOT NULL,
    `nb_students` int(11) NOT NULL,
    `nb_adults` int(11) NOT NULL,
    `pricetol` decimal(10, 2) NOT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

ALTER TABLE reservations
    ADD CONSTRAINT chk_out_sup_chk_in
    CHECK (checkout_date > checkin_date);

INSERT INTO rooms (category, urlImg1, urlImg2, urlImg3, description, price)
VALUES
('Chambre Basic', '../public/image/chambre_basic.jpeg', '', '', 'Chambre avec un lit double', 150.00),
('Chambre Classique', '../public/image/chambre_classique.jpeg', '../public/image/salon_classique.jpeg', '', 'Chambre avec lit double et salon', 200.00),
('Chambre Haut de Gamme', '../public/image/chambre_haut_de_gamme.jpeg', '../public/image/salon_haut_de_gamme.jpeg', '', 'Chambre avec un lit double, salon et baignoire', 520.00),
('Suite Lovers', '../public/image/suite_lover.jpeg', '../public/image/salon_lover.jpeg', '', 'Suite pour les LOVERS ...', 800.00),
('Suite Présidentielle', '../public/image/suite_presidentielle.jpeg', '../public/image/suite_presidentielle2.jpeg', '../public/image/suite_presidentielle3.jpeg', 'Suite Présidentielle tout compris vos désir sont des ordres', 2000.00);
