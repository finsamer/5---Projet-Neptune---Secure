<?php

namespace db;

class User
{
    public int $id;

    public string $firstname;
    public string $lastname;
    public string $email;

    public string $password;
    public int $tel;
    public string $address;
    public string $city;
    public int $postal_code;
    public string $country;
    public bool $is_admin;

    public function __construct(int $id, string $firstname, string $lastname, string $email, string $password, int $tel, string $address, string $city, int $postal_code, string $country, bool $is_admin)
    {
        $this->id = $id;
        $this->firstname = $firstname;
        $this->lastname = $lastname;
        $this->email = $email;
        $this->password = $password;
        $this->tel = $tel;
        $this->address = $address;
        $this->city = $city;
        $this->postal_code = $postal_code;
        $this->country = $country;
        $this->is_admin = $is_admin;
    }
    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

}
