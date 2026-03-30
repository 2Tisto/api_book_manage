<?php
    // GET /book
    // GET /Book/{id}
    // POST /Book
    // PUT /Book/{id}
    // PATCH /Book/{id}
    // DELETE /Book{id}

    include("../models/Model.php");

    class Controller{
        public $model;

        public function __construct(){
            $this->model = new Model();
        }
        public function main(){
            $body = json_decode(file_get_contents("php://input"), true);
            $method = $_SERVER["REQUEST_METHOD"];
            $uri = str_replace("/api_book_management/public/", "", $_SERVER["REQUEST_URI"]); //$_SERVER["REQUEST_URI"]; // parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH); // $_SERVER["PATH_INFO"];
            if($method == "GET"){
                if(trim($uri, "/") == "books"){
                    $book = $this->model->getBooks();
                    if($book){
                        echo json_encode($book);
                    }else{
                        http_response_code(404);
                        echo json_encode([
                            "error" => "Aucun livre dans la base"
                        ]);
                    }
                }
                elseif(count(explode("/", trim($uri, "/"))) == 2 && explode("/", trim($uri, "/"))[0] == "book"){
                    $id = explode("/", trim($uri, "/"))[1];
                    $book = $this->model->getBook($id);
                    if($book){
                        echo json_encode($book);
                    }else{
                        http_response_code(404);
                        echo json_encode([
                            "error" => "Livre indexé non disponible"
                        ]);
                    }
                    
                }
            }
            elseif(count(explode("/", trim($uri, "/"))) == 2 && explode("/", trim($uri, "/"))[0] == "book"){
                $id = explode("/", trim($uri, "/"))[1];
                
                if($method == "PUT"){   
                    if($this->model->setBook($body, $id)){
                        echo json_encode([
                            "message" => "Données du livre modifée avec succes."
                        ]);
                    }
                    else{
                        echo json_encode([
                            "error" => "Action non effectuée."
                        ]);
                    }
                    http_response_code(200);
                }elseif($method == "PATCH"){
                    if($this->model->modifyBook($body, $id)){
                        http_response_code(200);
                        echo json_encode([
                            "message" => "Données du livre partiellement modifée avec succes."
                        ]);
                    }
                    else{
                        echo json_encode([
                            "error" => "Action non effectuée."
                        ]);
                    }
                }elseif($method == "DELETE"){
                    $book = $this->model->getBook($id);
                    if($this->model->deleteBook($id)){
                        http_response_code(200);
                        echo json_encode([
                            "message" => "livre ".$book["nom"]." supprimé avec succes."
                        ]);
                    }
                }
            }elseif($method == "POST" && trim($uri, "/") == "book"){
                if($this->model->addBook($body)){
                    http_response_code(201);
                    echo json_encode([
                        "message" => "livre ".$body["nom"]. " crée avec succes."
                    ]);
                }else{
                    http_response_code(400);
                    echo json_encode([
                        "error" => "Impossible d'ajouter de livre"
                    ]);
                }
            }
        }
    }
?>