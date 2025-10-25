<?php

class Database{

    public static $connection;

    public static function setUpConnection(){

        if (!isset(Database::$connection)) {
            Database::$connection = new mysqli("localhost", "root", "Freerunner2001@", "woodrosedb", "3306");
        }
    }

    //input update delete functons 
     
    public static function iud($q){

        Database::setUpConnection();
        Database::$connection->query($q);
    }
   // search functions
    public static function search($q){

        Database::setUpConnection();
        $resultset = Database::$connection->query($q);
        return $resultset;
    }
}
?>