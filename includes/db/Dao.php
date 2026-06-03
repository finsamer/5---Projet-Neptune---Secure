<?php

namespace db;

class Dao
{
    const DB_HOST = 'localhost';
    const DB_NAME = 'db_hotel_neptune';
    const DB_LOGIN = 'root';
    const DB_PASSWORD = '';

    protected $db;

    public function __construct(){
        $this->getConnection();
    }

    protected function getConnection() : void{
        global $db;
        $db = 'db';
        try{
            $this->db = new \PDO('mysql:host='.self::DB_HOST.';dbname='.self::DB_NAME, self::DB_LOGIN, self::DB_PASSWORD);
            $this->db->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            //echo "Connexion réussie";
        }catch(\Exception $e){
            error_log('Echec : '.$e->getMessage());
            die();
        }
    }
}