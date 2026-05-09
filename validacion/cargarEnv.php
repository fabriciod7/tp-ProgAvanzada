<?php
    use Dotenv\Dotenv;

    require_once __DIR__ . "/../vendor/autoload.php";
    $dotenv = Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->load();
    //IMPORTANTE: CARGAR ESTE SCRIPT EN LOS .PHP QUE SE VAYA A USAR $_ENV
?>