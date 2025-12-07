<?php
class baza{
    const USERNAME="root";
    const PASSWORD="root";
    const DBNAME="kursach";
    const SERVER="localhost";

    function __construct(){
        $host = self::SERVER;
        $dbname = self::DBNAME;
        $username = self::USERNAME;
        $password = self::PASSWORD;
        try {
            $conn = new PDO ("mysql:host=$host;dbname=$dbname", $username, $password);
            // Установка режима исключений для обработки ошибок
            $conn->setAttribute (PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection=$conn;
        } catch (PDOException $e) {
            // Вывод сообщения об ошибке
            echo "Connection failed: " . $e->getMessage ();
        }


    }//__construct

    function _destruct(){
        $this->connection=null;
    }//_destruct


}
?>