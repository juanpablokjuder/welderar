<?php

function conectarDB($sql){
    $conexion= mysqli_connect('localhost','root','','ecommerce');
    $resultado= mysqli_query($conexion, $sql);
    return $resultado;
}

function callApi($url, $method = 'GET', $body = null, $headers = []) {
    $url = "http://localhost/Api_Ecommerce/" . $url;

    // Inicializa cURL
    $ch = curl_init($url);

    // Configura cURL
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

    // Si se envía un body, configúralo
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        $headers[] = 'Content-Type: application/json';
    }

    // Si hay headers, añádelos
    if (!empty($headers)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    }

    // Ejecuta la solicitud
    $response = curl_exec($ch);

    // Manejo de errores
    if (curl_errno($ch)) {
        echo "Error: " . curl_error($ch);
        $data = null;
    } else {
        $data = json_decode($response, true);
    }

    // Cierra cURL
    curl_close($ch);

    return $data;
}

function ver($array){
    echo "<pre>";
    var_dump($array);
    echo "</pre>";
}


function fileToBase64($rutaArchivo){
    $archivoBase64 = "";
    if (file_exists($rutaArchivo)) {
        // Lee el contenido del archivo
        $contenidoArchivo = file_get_contents($rutaArchivo);
        // Convierte el contenido del archivo a base64
        $archivoBase64 = base64_encode($contenidoArchivo);
    }
    return $archivoBase64;
}
function MostrarError(){
    if(isset($_SESSION["ERROR"])){
        if($_SESSION["ERROR"]!=""){
            ?>
            <div class="contError" id="error">
                <?php echo $_SESSION["ERROR"] ?>
            </div>
            <?php 
            $_SESSION["ERROR"]="";
        }
    }

}
function error($string){
    $_SESSION["ERROR"]=$string;
    
}
function eliminarStringHastaCaracter($string,$caracter){
    while($string[0]!=$caracter[0]){
        $string=substr($string, 1);
    }
    $string=substr($string, 1);
    return $string;
}


function writeLog($data, $file = 'app_log.txt') {
    $logFile = __DIR__ . '/' . $file;
    $timestamp = date('Y-m-d H:i:s');

    // Convierte el array en texto legible si es un array o un objeto
    $formattedData = "[$timestamp] " . (is_array($data) || is_object($data) ? print_r($data, true) : $data) . PHP_EOL;

    // Escribe el mensaje en el archivo
    error_log($formattedData, 3, $logFile);
}

function validarGerenteGeneral(){
    if($_SESSION['rol']!=2){
        // session_start();
        $_SESSION['ERROR']="ACCESO DENEGADO";
         header("location: ".$GLOBALS['pathInicio']);
        die;
    }
}
function validarGerenteOEncargado(){
    if($_SESSION['rol']==0){
        // session_start();
        $_SESSION['ERROR']="ACCESO DENEGADO";
         header("location: ".$GLOBALS['pathInicio']);
        die;
    }
}
function obtenerNombreDia($fecha) {
    // Divide la fecha en día, mes y año
    list($dia, $mes, $anio) = explode('/', $fecha);
    
    // Convierte la fecha en un timestamp
    $timestamp = strtotime("$anio-$mes-$dia");
    
    // Obtiene el nombre abreviado del día
    $nombreDia = date('D', $timestamp);
    if($nombreDia == "Mon"){
        $nombreDia = "Lunes";
    }
    if($nombreDia == "Tue"){
        $nombreDia = "Martes";
    }
    if($nombreDia == "Wed"){
        $nombreDia = "Miercoles";
    }
    if($nombreDia == "Thu"){
        $nombreDia = "Jueves";
    }
    if($nombreDia == "Fri"){
        $nombreDia = "Viernes";
    }
    if($nombreDia == "Sat"){
        $nombreDia = "Sabado";
    }
    if($nombreDia == "Sun"){
        $nombreDia = "Domingo";
    }
    return $nombreDia;
}
function obtenerDiasEnMes($fecha) {
    $mes = $fecha[5].$fecha[6];
    $anio = $fecha[0].$fecha[1].$fecha[2].$fecha[3];
    // Validar que el número de mes esté dentro del rango válido
    if ($mes < 1 || $mes > 12) {
        return "Número de mes inválido";
    }

    // Validar el año (puedes agregar más validaciones si es necesario)
    if ($anio < 1) {
        return "Año inválido";
    }

    // Obtener el número de días en el mes y año especificados
    $diasEnMes = date('t', mktime(0, 0, 0, $mes, 1, $anio));

    return $diasEnMes;
}
function llenarArrayConNumeros($numero) {
    // Validar que el número esté en el rango válido (28-31)
    if ($numero < 28 || $numero > 31) {
        return "Número fuera de rango";
    }

    $arrayNumeros = array();

    for ($i = 1; $i <= $numero; $i++) {
        $arrayNumeros[] = $i;
    }

    return $arrayNumeros;
}
function llenarArrayConCeros($numero) {
    // Validar que el número esté en el rango válido (28-31)
    if ($numero < 28 || $numero > 31) {
        return "Número fuera de rango";
    }

    $arrayNumeros = array();

    for ($i = 1; $i <= $numero; $i++) {
        $arrayNumeros[] = 0;
    }

    return $arrayNumeros;
}
function obtener_ip_local() {
    // Si la dirección IP del cliente está detrás de un proxy, 
    // la dirección IP real del cliente podría estar en la cabecera 'HTTP_X_FORWARDED_FOR'
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        // Intentamos obtener la dirección IPv4 del cliente directamente desde 'REMOTE_ADDR'
        $ip = $_SERVER['REMOTE_ADDR'];
        // Verificamos si la dirección IP es una dirección IPv6
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            // Si es IPv6, forzamos el uso de IPv4
            $ip = $_SERVER['SERVER_ADDR'];
        }
    }
    return $ip;
}

function logued(){
    if(!isset($_SESSION['usuario'])){
        
    }
}
