<?php

namespace db;
require_once __DIR__ . '/Reservation.php';
require_once __DIR__ . '/Dao.php';

class ReservationDao extends Dao
{
    public function getReservations(): array
    {
        global $db;
        $select = $this->$db->prepare('SELECT * FROM reservations');
        $select->execute();
        $result = $select->fetchAll();
        $reservations = [];
        foreach($result as $line){
            $reservations[] = self::getReservationFromResultSet($line);
        }
        return $reservations;
    }

    public function getReservationsByID(int $id): Reservation|False
    {
        $db = $this->db;
        $select = $this->$db->prepare('SELECT * FROM reservations WHERE id = :id');
        $select->execute(['id' => $id]);
        $result = $select->fetch();
        if(empty($result)){
            return False;
        }
        return self::getReservationFromResultSet($result);
    }

    public function getReservationStatus(string $checkin_date, string $checkout_date): string
    {
        $current_date = new \DateTime();
        $checkin = new \DateTime($checkin_date);
        $checkout = new \DateTime($checkout_date);

        if ($current_date < $checkin) {
            return 'A venir';
        } elseif ($current_date > $checkout) {
            return 'Terminer';
        } else {
            return 'En cours';
        }
    }

    public function getReservationsByRoomID(int $room_id): array
    {
        global $db;
        $select = $this->$db->prepare('SELECT * FROM reservations WHERE room_id = :room_id');
        $select->execute(['room_id' => $room_id]);
        $result = $select->fetchAll();
        $reservations = [];
        foreach($result as $line){
            $reservations[] = self::getReservationFromResultSet($line);
        }
        return $reservations;
    }

    public function getReservationsByCheckinDate(string $checkin_date): array
    {
        $select = $this->db->prepare('SELECT * FROM reservations WHERE checkin_date = :checkin_date');
        $select->execute(['checkin_date' => $checkin_date]);
        $result = $select->fetchAll();
        $reservations = [];
        foreach($result as $line){
            $reservations[] = self::getReservationFromResultSet($line);
        }
        return $reservations;
    }

    public function getReservationsByCheckoutDate(string $checkout_date): array
    {
        $select = $this->db->prepare('SELECT * FROM reservations WHERE checkout_date = :checkout_date');
        $select->execute(['checkout_date' => $checkout_date]);
        $result = $select->fetchAll();
        $reservations = [];
        foreach($result as $line){
            $reservations[] = self::getReservationFromResultSet($line);
        }
        return $reservations;
    }

    public function getReservationsByUserID(int $user_id): array
    {
        global $db;
        $select = $this->$db->prepare('SELECT * FROM reservations WHERE user_id = :user_id');
        $select->execute(['user_id' => $user_id]);
        $result = $select->fetchAll();
        $reservations = [];
        foreach($result as $line){
            $line['status'] = $this->getReservationStatus($line['checkin_date'], $line['checkout_date']);
            $reservations[] = self::getReservationFromResultSet($line);
        }
        return $reservations;
    }
    public function isRoomAvailable(int $room_id, string $checkin_date, string $checkout_date): bool
    {
        $select = $this->$db->prepare('SELECT COUNT(*) FROM reservations WHERE room_id = :room_id AND (checkin_date < :checkout_date AND checkout_date > :checkin_date)');
        $select->execute([
            'room_id' => $room_id,
            'checkin_date' => $checkin_date,
            'checkout_date' => $checkout_date
        ]);
        $count = $select->fetchColumn();
        return $count == 0;
    }


    public function addNewReservation(int $user_id, int $room_id, string $checkin_date, string $checkout_date, int $nb_children, int $nb_students, int $nb_adults, float $pricetol): void
    {
        $insert = $this->$db->prepare('INSERT INTO reservations (user_id, room_id, checkin_date, checkout_date, nb_children, nb_students, nb_adults, pricetol) VALUES (:user_id, :room_id, :checkin_date, :checkout_date, :nb_children, :nb_students, :nb_adults, :pricetol)');
        $insert->execute([
            'user_id' => $user_id,
            'room_id' => $room_id,
            'checkin_date' => $checkin_date,
            'checkout_date' => $checkout_date,
            'nb_children' => $nb_children,
            'nb_students' => $nb_students,
            'nb_adults' => $nb_adults,
            'pricetol' => $pricetol
        ]);
    }
    public function getTotalRevenue(): float
    {
        $db = $this->db;
        $query = $this->$db->prepare('SELECT SUM(pricetol) as total_revenue FROM reservations');
        $query->execute();
        $result = $query->fetch();
        return $result['total_revenue'] ?? 0.0;
    }

    public function getTotalReservations(): int
    {
        $db = $this->db;
        $query = $this->$db->prepare('SELECT COUNT(*) as total_reservations FROM reservations');
        $query->execute();
        $result = $query->fetch();
        return $result['total_reservations'] ?? 0;
    }

    private static function getReservationFromResultSet(array $line) : Reservation{
        $status = (new ReservationDao)->getReservationStatus($line['checkin_date'], $line['checkout_date']);
        return new Reservation($line['id'], $line['user_id'], $line['room_id'], $line['checkin_date'], $line['checkout_date'], $line['nb_children'], $line['nb_students'], $line['nb_adults'], $line['pricetol'], $status);
    }

    public function getReservationByID(int $reservation_id): false|Reservation
    {
        $db = $this->db;
        $select = $this->$db->prepare('SELECT * FROM reservations WHERE id = :id');
        $select->execute(['id' => $reservation_id]);
        $result = $select->fetch();
        if(empty($result)){
            return False;
        }
        return self::getReservationFromResultSet($result);
    }
}