<?php
require "app/app.php";
html("Werlderar | Compra");
$carrito = new Carrito();
$carrito->agregarProducto(1, 1, 'rojo');
?>
<script src="https://sdk.mercadopago.com/js/v2"></script>
<div class="container mt-5">
  <h1 class="text-center">Página de Pago</h1>
  <form class="mt-4">
    <h3>Informacion Personal</h3>
    <div class="mb-3">
      <label for="nombre" class="form-label">Nombre Completo</label>
      <input type="text" class="form-control" id="nombre" placeholder="Ingrese su nombre" required>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" placeholder="Ingrese su email" required>
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Telefono</label>
      <input type="email" class="form-control" id="email" placeholder="Ingrese su telefono" required>
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Dirección</label>
      <input type="email" class="form-control" id="email" placeholder="Ingrese su dirección" required>
    </div>
  </form>
  <div class="mt-4">
    <h3>Items</h3>
    <?php
    echo "test";
    ver($_SESSION);
    ?>
    <ul class="list-group mb-3">
      <li class="list-group-item d-flex align-items-center">
        <img src="https://via.placeholder.com/50" alt="Producto 1" class="me-3">
        <div>
          <div>
            <span class="me-auto">Producto 1</span>
          </div>
          <div>
            <span>P/U: $10.00</span>
            <span class="ms-4">X: 1</span>
            <span class="ms-4 fw-bold">Total: $10.00</span>
          </div>
        </div>

      </li>
      <li class="list-group-item d-flex align-items-center">
        <img src="https://via.placeholder.com/50" alt="Producto 2" class="me-3">
        <span class="me-auto">Producto 2</span>
        <span>Precio Unitario: $15.00</span>
        <span class="ms-4">Cantidad: 2</span>
        <span class="ms-4 fw-bold">Total: $30.00</span>
      </li>
      <li class="list-group-item d-flex align-items-center">
        <img src="https://via.placeholder.com/50" alt="Producto 3" class="me-3">
        <span class="me-auto">Producto 3</span>
        <span>Precio Unitario: $20.00</span>
        <span class="ms-4">Cantidad: 1</span>
        <span class="ms-4 fw-bold">Total: $20.00</span>
      </li>
    </ul>
    <h3>Total: $100</h3>
    <div id="button-checkout" class="w-100">
    </div>
  </div>
  <script>
    async function inicializarMercadoPago() {
      try {
        // Obtener el preferenceId desde tu API
        const response = await fetch('https://welderar.com/Api/MercadoPagoController/preferenceId');

        if (!response.ok) {
          throw new Error("Error al obtener el preferenceId");
        }
        const data = await response.json();
        console.log(data);

        // Inicializar MercadoPago
        const mp = new MercadoPago('APP_USR-a8ce3b41-6c1b-45fa-91ff-fe5bb0759b10'); // Clave pública

        mp.checkout({
          preference: {
            id: data.Data, // Pasar el ID de la preferencia
          },
          render: {
            container: '#button-checkout', // Contenedor donde se muestra el botón
            label: 'Pagar',
          },
        });

      } catch (error) {
        console.error("Error al inicializar MercadoPago:", error.message);
      }
    }

    // Llamar a la función para inicializar el checkout
    inicializarMercadoPago();
  </script>
</div>


</div>


<?php footer(); ?>
<!-- Bootstrap JS -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Swiper.js -->
<!-- <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script> -->
<style>
  /* Contenedor de los círculos */
  .radio-group {
    display: flex;
    gap: 15px;
    justify-content: center;
    align-items: center;
  }

  /* Ocultar los inputs radio */
  .radio-group input[type="radio"] {
    display: none;
  }

  /* Estilo de los círculos */
  .radio-group label {
    cursor: pointer;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid transparent;
    transition: border-color 0.3s;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  /* Imágenes dentro de los círculos */
  .radio-group label img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  /* Estilo cuando está seleccionado */
  .radio-group input[type="radio"]:checked+label {
    border-color: #007bff;
    /* Cambia el color del borde al seleccionar */
    box-shadow: 0 0 4px 2px rgba(0, 123, 255, 0.5);
    /* Opcional: añade un efecto de resplandor */
  }
</style>
<style>
  .number-input {
    display: inline-flex;
    align-items: center;
    border: 1px solid #ccc;
    border-radius: 5px;
    overflow: hidden;
    font-family: Arial, sans-serif;
  }

  .number-input button {
    background-color: #f0f0f0;
    border: none;
    width: 45px;
    height: 45px;
    cursor: pointer;
    font-size: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.3s;
  }

  .number-input button:hover {
    background-color: #e0e0e0;
  }

  .number-input input {
    border: none;
    width: 60px;
    text-align: center;
    font-size: 25px;
    outline: none;
    padding: 4px;
    -moz-appearance: textfield;
    /* Quitar flechas en Firefox */
  }

  /* Quitar flechas en navegadores basados en Webkit */
  .number-input input::-webkit-inner-spin-button,
  .number-input input::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }
</style>
<script>
  // Configuración del slider de miniaturas
  const thumbsSlider = new Swiper('.thumbs-slider', {
    slidesPerView: 3, // Cantidad de miniaturas visibles
    spaceBetween: 10, // Espaciado entre miniaturas
    freeMode: true,
    watchSlidesProgress: true, // Sincronización con el slider principal
  });

  // Configuración del slider principal
  const mainSlider = new Swiper('.main-slider', {
    loop: true,
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    thumbs: {
      swiper: thumbsSlider, // Conexión con las miniaturas
    },
  });
</script>
<script>
  function changeValue(delta) {
    const input = document.getElementById('number');
    const currentValue = parseInt(input.value) || 0;
    const min = parseInt(input.min) || -Infinity;
    const max = parseInt(input.max) || Infinity;

    const newValue = currentValue + delta;
    if (newValue >= min && newValue <= max) {
      input.value = newValue;
    }
  }
</script>