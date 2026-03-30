
<?php
    class Database{
        public static function connect(){
            $host = "localhost";
            $dbname = "book_manage";
            $user = "root";
            $password = "";
            return new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
        }
    }
?>