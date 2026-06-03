<?php

namespace db;
require_once __DIR__ . '/Rooms.php';
require_once __DIR__ . '/Dao.php';

class RoomsDao extends Dao
{
            public function getRooms(): array
            {
                global $db;
                $select = $this->$db->prepare('SELECT * FROM rooms');
                $select->execute();
                $result = $select->fetchAll();
                $rooms = [];
                foreach($result as $line){
                    $rooms[] = self::getRoomFromResultSet($line);
                }
                return $rooms;
            }


            public function getRoomsByID(int $id): Rooms|False
            {
                $db = $this->db;
                $select = $this->$db->prepare('SELECT * FROM rooms WHERE id = :id');
                $select->execute(['id' => $id]);
                $result = $select->fetch();
                if(empty($result)){
                    return False;
                }
                return self::getRoomFromResultSet($result);
            }

            public function getRoomsByCategory(string $category): array
            {
                global $db;
                $select = $this->$db->prepare('SELECT * FROM rooms WHERE category = :category');
                $select->execute(['category' => $category]);
                $result = $select->fetchAll();
                $rooms = [];
                foreach($result as $line){
                    $rooms[] = self::getRoomFromResultSet($line);
                }
                return $rooms;
            }

            public function getRoomIdByCategory(string $category): Rooms|False
            {
                $select = $this->db->prepare('SELECT id FROM rooms WHERE category = :category');
                $select->execute(['category' => $category]);
                $result = $select->fetch();
                if (empty($result)) {
                    return false;
                }
                return self::getRoomFromResultSet($result);
            }

            public function getRoomsByName(string $name): array
            {
                $select = $this->db->prepare('SELECT * FROM rooms WHERE name = :name');
                $select->execute(['name' => $name]);
                $result = $select->fetchAll();
                $rooms = [];
                foreach($result as $line){
                    $rooms[] = self::getRoomFromResultSet($line);
                }
                return $rooms;
            }

            public function filterRooms(): array {
                $category = $_GET['category'] ?? 'all';
                $roomDao = new \db\RoomsDao();
                if($category === 'all'){
                    return $roomDao->getRooms();
                }
                return $roomDao->getRoomsByCategory($category);
            }

            public function getRoomsByPrice(int $price): array
            {
                $select = $this->db->prepare('SELECT * FROM rooms WHERE price = :price');
                $select->execute(['price' => $price]);
                $result = $select->fetchAll();
                $rooms = [];
                foreach($result as $line){
                    $rooms[] = self::getRoomFromResultSet($line);
                }
                return $rooms;
            }

            public function getRoomsByDescription(string $description): array
            {
                $select = $this->db->prepare('SELECT * FROM rooms WHERE description = :description');
                $select->execute(['description' => $description]);
                $result = $select->fetchAll();
                $rooms = [];
                foreach($result as $line){
                    $rooms[] = self::getRoomFromResultSet($line);
                }
                return $rooms;
            }

            public function getRoomsByurlImg(string $urlImg): array
            {
                $select = $this->db->prepare('SELECT * FROM rooms WHERE urlImg = :urlImg1');
                $select->execute(['urlImg' => $urlImg]);
                $result = $select->fetchAll();
                $rooms = [];
                foreach($result as $line){
                    $rooms[] = self::getRoomFromResultSet($line);
                }
                return $rooms;
            }

            public function addRoom(Rooms $room): void
            {
                $insert = $this->$db->prepare('INSERT INTO rooms (category, urlImg1, urlImg2, urlImg3, description, price, douche, baignoire, piscine, cuisine, jacuzzi, salon, terrasse, wifi, tv, superficie) VALUES (:category, :urlImg1, :urlImg2, :urlImg3, :description, :price, :douche, :baignoire, :piscine, :cuisine, :jacuzzi, :salon, :terrasse, :wifi, :tv, :superficie)');
                $insert->execute([
                    'category' => $room->category,
                    'urlImg1' => $room->urlImg1,
                    'urlImg2' => $room->urlImg2,
                    'urlImg3' => $room->urlImg3,
                    'description' => $room->description,
                    'price' => $room->price,
                    'douche' => $room->douche,
                    'baignoire' => $room->baignoire,
                    'piscine' => $room->piscine,
                    'cuisine' => $room->cuisine,
                    'jacuzzi' => $room->jacuzzi,
                    'salon' => $room->salon,
                    'terrasse' => $room->terrasse,
                    'wifi' => $room->wifi,
                    'tv' => $room->tv,
                    'superficie' => $room->superficie
                ]);
            }

        public function updateRoom(Rooms $updatedRoom): void
        {
            $update = $this->$db->prepare('UPDATE rooms SET category = :category, urlImg1 = :urlImg1, urlImg2 = :urlImg2, urlImg3 = :urlImg3, description = :description, price = :price, douche = :douche, baignoire = :baignoire, piscine = :piscine, cuisine = :cuisine, jacuzzi = :jacuzzi, salon = :salon, terrasse = :terrasse, wifi = :wifi, tv = :tv, superficie = :superficie WHERE id = :id');
            $update->execute([
                'id' => $updatedRoom->id,
                'category' => $updatedRoom->category,
                'urlImg1' => $updatedRoom->urlImg1,
                'urlImg2' => $updatedRoom->urlImg2,
                'urlImg3' => $updatedRoom->urlImg3,
                'description' => $updatedRoom->description,
                'price' => $updatedRoom->price,
                'douche' => $updatedRoom->douche,
                'baignoire' => $updatedRoom->baignoire,
                'piscine' => $updatedRoom->piscine,
                'cuisine' => $updatedRoom->cuisine,
                'jacuzzi' => $updatedRoom->jacuzzi,
                'salon' => $updatedRoom->salon,
                'terrasse' => $updatedRoom->terrasse,
                'wifi' => $updatedRoom->wifi,
                'tv' => $updatedRoom->tv,
                'superficie' => $updatedRoom->superficie
            ]);
        }

        public function deleteRoomById(int $id): bool{
            $db = $this->db;
            $delete = $this->$db->prepare('DELETE FROM rooms WHERE id = :id');
            $delete->execute(['id' => $id]);
            return $delete->rowCount() > 0;
        }
            private static function getRoomFromResultSet(array $result): Rooms
            {
                return new Rooms(
                    (int) $result['id'],
                    $result['category'],
                    $result['urlImg1'],
                    $result['urlImg2'],
                    $result['urlImg3'],
                    $result['description'],
                    (float) $result['price'],
                    (bool) ($result['douche'] ?? false),
                    (bool) ($result['baignoire'] ?? false),
                    (bool) ($result['piscine'] ?? false),
                    (bool) ($result['cuisine'] ?? false),
                    (bool) ($result['jacuzzi'] ?? false),
                    (bool) ($result['salon'] ?? false),
                    (bool) ($result['terrasse'] ?? false),
                    (bool) ($result['wifi'] ?? false),
                    (bool) ($result['tv'] ?? false),
                    (int) ($result['superficie'] ?? 0)
                );
            }




}