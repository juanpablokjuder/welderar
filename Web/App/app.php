<?php
session_start();
require "config.php";
require "funciones.php";
require "carrito.php";


$obj = [
    "ip" => $_SERVER['REMOTE_ADDR'] ?? '',
    "user_agent" => $_SERVER['HTTP_USER_AGENT'] ?? '',
    "referer" => $_SERVER['HTTP_REFERER'] ?? '',
    "url" => $_SERVER['REQUEST_URI'] ?? ''
];
$visita = callApi("Visita/insertar", 'POST', $obj);
?>