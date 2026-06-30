<?php
require "functions/funciones.php";
$pathInicio="/Admin/";
// require "database/database.php";
// require "models/_models.php";
if(session_status() != 2){
  session_start();
}
// $_SESSION['usuario'] = [
//     'Nombre' => 'asd'
// ];
if(empty($_SESSION) || !isset($_SESSION['usuario'])){
    $paginaDestino = $pathInicio . 'Login';
    $paginaDestino2 = $pathInicio . 'app/views/Login.php';
    // Obtener la ruta actual
    $paginaActual = $_SERVER['REQUEST_URI'];
    if ($paginaActual !== $paginaDestino && $paginaActual !== $paginaDestino2) {
         header('Location:'.$pathInicio . 'Login');
         die;
    }
}