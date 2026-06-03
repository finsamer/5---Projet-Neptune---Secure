<?php

namespace db;
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/Dao.php';
class UserDao extends Dao
{

    public function getUsers(): array
    {
        global $db;
        $select = $this->$db->prepare('SELECT * FROM users');
        $select->execute();
        $result = $select->fetchAll();
        $users = [];
        foreach($result as $line){
            $users[] = self::getUserFromResultSet($line);
        }
        return $users;
    }

    public function getUsersByID(int $id): User|False
    {
        global $db;
        $select = $this->$db->prepare('SELECT * FROM users WHERE id = :id');
        $select->execute(['id' => $id]);
        $result = $select->fetch();
        if(empty($result)){
            return False;
        }
        return self::getUserFromResultSet($result);
    }

    public function addUser(string $firstname, string $lastname, string $email, string $hashed_password, string $tel, string $address, string $city, int $postal_code, string $country, bool $is_admin = False): bool
    {
        $insert = $this->$db->prepare('INSERT INTO users (firstname, lastname, email, password, tel, address, city, postal_code, country, is_admin) VALUES (:firstname, :lastname, :email, :password, :tel, :address, :city, :postal_code, :country, :is_admin)');
        return $insert->execute(['firstname' => $firstname, 'lastname' => $lastname, 'email' => $email, 'password' => $hashed_password, 'tel' => $tel, 'address' => $address, 'city' => $city, 'postal_code' => $postal_code, 'country' => $country, 'is_admin' => $is_admin]);
    }

    public function authenticate(string $email, string $password): int|False
    {
        global $db;
        $select = $this->$db->prepare('SELECT id, password FROM users WHERE email = :email');
        $select->execute(['email' => $email]);
        $result = $select->fetch();
        if ($result && password_verify($password, $result['password'])) {
            return $result['id'];
        }
        return False;
    }

    public function deleteUserByID(int $id){
        $delete = $this->$db->prepare('DELETE FROM users WHERE id = :id');
        return $delete->execute(['id' => $id]);
    }

    public function updateUser(int $id, ?string $firstname = null, ?string $lastname = null, ?string $email = null, ?string $hashed_password = null, ?string $tel = null, ?string $address = null, ?string $city = null, ?int $postal_code = null, ?string $country = null, ?bool $is_admin = null): bool {
        global $db;
        $fields = [];
        $params = ['id' => $id];

        if ($firstname !== null) {
            $fields[] = 'firstname = :firstname';
            $params['firstname'] = $firstname;
        }
        if ($lastname !== null) {
            $fields[] = 'lastname = :lastname';
            $params['lastname'] = $lastname;
        }
        if ($email !== null) {
            $fields[] = 'email = :email';
            $params['email'] = $email;
        }
        if ($hashed_password !== null) {
            $fields[] = 'password = :password';
            $params['password'] = $hashed_password;
        }
        if ($tel !== null) {
            $fields[] = 'tel = :tel';
            $params['tel'] = $tel;
        }
        if ($address !== null) {
            $fields[] = 'address = :address';
            $params['address'] = $address;
        }
        if ($city !== null) {
            $fields[] = 'city = :city';
            $params['city'] = $city;
        }
        if ($postal_code !== null) {
            $fields[] = 'postal_code = :postal_code';
            $params['postal_code'] = $postal_code;
        }
        if ($country !== null) {
            $fields[] = 'country = :country';
            $params['country'] = $country;
        }
        if ($is_admin !== null) {
            $fields[] = 'is_admin = :is_admin';
            $params['is_admin'] = $is_admin;
        }

        if (empty($fields)) {
            return false;
        }
        $update = $this->$db->prepare('UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = :id');
        return $update->execute($params);
    }

    private static function getUserFromResultSet(array $line): User{
        return new User($line['id'], $line['firstname'], $line['lastname'], $line['email'], $line['password'], $line['tel'], $line['address'], $line['city'], $line['postal_code'], $line['country'], $line['is_admin']);
    }
}