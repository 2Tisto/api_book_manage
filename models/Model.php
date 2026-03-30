<?php
    include("../config/Database.php");
    class Model{
        public $pdo;
        public function __construct(){
            $this->pdo = Database::connect();
        }

        public function getBooks(){
            $query = "SELECT * FROM book";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        public function getBook($id){
            $query = "SELECT * FROM book WHERE id = :id";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":id", $id);
            if($stmt->execute()){
                return $stmt->fetch(\PDO::FETCH_ASSOC);
            }
        }

        public function addBook($data){
            
            $query = "INSERT INTO book (nom, author, anne_edition, maison_edition) VALUES (:nom, :author, :anne_edition, :maison_edition)";
            $stmt = $this->pdo->prepare($query);
            return $stmt->execute([
                ":nom" => $data["nom"],
                ":author" => $data["author"],
                ":anne_edition" => $data["anne_edition"],
                ":maison_edition" => $data["maison_edition"]
            ]);
        }

        public function setBook($data, $id){
            // pour PUT
            $allowKey = ["nom", "author", "anne_edition", "maison_edition"];
            foreach($allowKey as $key){
                if(!isset($data[$key])){
                    return false;
                }
            }
            $query = "UPDATE book SET nom = :nom, author = :author, anne_edition = :anne_edition, maison_edition = :maison_edition WHERE id = :id";
            $stmt = $this->pdo->prepare($query);
            return $stmt->execute([
                ":id" => $id,
                ":nom" => $data["nom"],
                ":author" => $data["author"],
                ":anne_edition" => $data["anne_edition"],
                ":maison_edition" => $data["maison_edition"]
            ]);
        }

        public function modifyBook($data, $id){
            // pour PATCH
            $allowKey = ["nom", "author", "anne_edition", "maison_edition"];
            foreach($data as $key => $value){
                if(isset($data[$key]) && in_array($key, $allowKey)){
                    $fields[] = "$key = :$key";
                    $param[":$key"] = $value;
                }
            }
            $param[":id"] =$id;
            $query = "UPDATE book SET ".implode(",", $fields)." WHERE id = :id";
            $stmt = $this->pdo->prepare($query);
            return $stmt->execute($param);
        }

        public function deleteBook($id){
            $query = "DELETE FROM book WHERE id = :id";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":id", $id);
            return $stmt->execute();
        }
    }
?>