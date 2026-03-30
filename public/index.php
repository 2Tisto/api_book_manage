<?php
    header("Content-Type: application/json");
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    
    include_once("../controllers/Controller.php");
    $controller = new Controller();
    $controller->main();
?>