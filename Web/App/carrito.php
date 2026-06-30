<?php
class Carrito
{
    private $sessionKey;

    public function __construct($sessionKey = 'carrito')
    {
        // session_start(); // Inicia la sesión si no está ya iniciada
        $this->sessionKey = $sessionKey;

        // Inicializa el carrito en la sesión si no existe
        if (!isset($_SESSION[$this->sessionKey])) {
            $_SESSION[$this->sessionKey] = [];
        }
    }

    // Agregar un producto al carrito
    public function agregarProducto($idProducto, $cantidad = 1, $color = null)
    {
        foreach ($_SESSION[$this->sessionKey] as &$producto) {
            if ($producto['idProducto'] === $idProducto && $producto['color'] === $color) {
                $producto['cantidad'] += $cantidad;
                return;
            }
        }

        // Si no existe, lo agrega como un nuevo producto
        $_SESSION[$this->sessionKey][] = [
            'idProducto' => $idProducto,
            'cantidad' => $cantidad,
            'color' => $color
        ];
    }

    // Eliminar un producto del carrito
    public function eliminarProducto($idProducto, $color = null)
    {
        foreach ($_SESSION[$this->sessionKey] as $index => $producto) {
            if ($producto['idProducto'] === $idProducto && $producto['color'] === $color) {
                unset($_SESSION[$this->sessionKey][$index]);
                $_SESSION[$this->sessionKey] = array_values($_SESSION[$this->sessionKey]); // Reindexa el array
                return;
            }
        }
    }

    // Actualizar la cantidad de un producto
    public function actualizarCantidad($idProducto, $cantidad, $color = null)
    {
        foreach ($_SESSION[$this->sessionKey] as &$producto) {
            if ($producto['idProducto'] === $idProducto && $producto['color'] === $color) {
                if ($cantidad > 0) {
                    $producto['cantidad'] = $cantidad;
                } else {
                    // Si la cantidad es 0, elimina el producto
                    $this->eliminarProducto($idProducto, $color);
                }
                return;
            }
        }
    }

    // Obtener todos los productos en el carrito
    public function obtenerProductos()
    {
        return $_SESSION[$this->sessionKey];
    }

    // Vaciar el carrito
    public function vaciarCarrito()
    {
        $_SESSION[$this->sessionKey] = [];
    }

    // Mostrar un resumen del carrito
    public function mostrarResumen()
    {
        if (empty($_SESSION[$this->sessionKey])) {
            return "El carrito está vacío.";
        }

        $resumen = "Resumen del carrito:\n";
        foreach ($_SESSION[$this->sessionKey] as $index => $producto) {
            $resumen .= "Posición $index: ID Producto: {$producto['idProducto']}, Cantidad: {$producto['cantidad']}, Color: {$producto['color']}\n";
        }
        return $resumen;
    }
    public function obtenerProductosPorId($idProducto)
    {
        $endpoint = 'productos/obtenerId';
        $body = [
            'id' => $idProducto
        ];

        $response = callApi($endpoint, 'POST', $body);

        // Validar la respuesta de la API
        if (!$response || $response['Respuesta'] !== 'OK') {
            throw new Exception("Error al obtener el producto: " . ($response['Mensaje'] ?? 'Error desconocido'));
        }

        // Retornar los datos del producto
        return $response['Data'][0] ?? [];
    }
}

?>