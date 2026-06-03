USE `db_hotel_neptune`;

ALTER TABLE `rooms`
    ADD COLUMN `douche` TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN `baignoire` TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN `piscine` TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN `cuisine` TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN `jacuzzi` TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN `salon` TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN `terrasse` TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN `wifi` TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN `tv` TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN `superficie` INT NOT NULL DEFAULT 25;

UPDATE `rooms` SET douche=1, wifi=1, superficie=22 WHERE category='Chambre Basic';
UPDATE `rooms` SET douche=1, salon=1, wifi=1, superficie=32 WHERE category='Chambre Classique';
UPDATE `rooms` SET douche=1, baignoire=1, salon=1, wifi=1, superficie=45 WHERE category='Chambre Haut de Gamme';
UPDATE `rooms` SET douche=1, baignoire=1, jacuzzi=1, salon=1, terrasse=1, wifi=1, tv=1, superficie=65 WHERE category='Suite Lovers';
UPDATE `rooms` SET douche=1, baignoire=1, piscine=1, cuisine=1, jacuzzi=1, salon=1, terrasse=1, wifi=1, tv=1, superficie=120 WHERE category='Suite Présidentielle';
