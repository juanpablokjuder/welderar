<?php
require "app/app.php";
html("Werlderar | Productos");

if (!isset($_GET['id'])) {
  exit;
}
$producto = callApi("Productos/obtenerId", 'POST', ["id" => $_GET['id']]);
// echo "<pre>";
// var_dump($producto);
// echo "</pre>";

?>


<div class="container mt-5">
  <div class="row">
    <!-- Slider Principal -->
    <div class="col-md-6">
      <div class="swiper main-slider">
        <div class="swiper-wrapper">
          <?php
          foreach ($producto['Data'][0]['Archivos'] as $archivo) {
            ?>
            <div class="swiper-slide">
              <img src="data:image/<?php echo $archivo['Extension'] ?>;base64,<?php echo $archivo['Base64'] ?>"
                alt="Imagen 1" class="img-fluid">
            </div>
          <?php } ?>
        </div>
        <!-- Paginación y flechas -->
        <div class="swiper-pagination"></div>
        <!-- <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div> -->
      </div>

      <!-- Slider de Miniaturas -->
      <div class="swiper thumbs-slider mt-3">
        <div class="swiper-wrapper">
          <?php
          foreach ($producto['Data'][0]['Archivos'] as $archivo) {
            ?>
            <div class="swiper-slide">
              <img src="data:image/<?php echo $archivo['Extension'] ?>;base64,<?php echo $archivo['Base64'] ?>"
                alt="Imagen 1" class="img-fluid">
            </div>
          <?php } ?>
        </div>
      </div>
    </div>

    <!-- Información del Producto -->
    <div class="col-md-6">
      <div class="container">
        <div class="mb-3">
          <h2 class="fw-bold "><?php echo $producto['Data'][0]['Nombre'] ?></h2>
        </div>

      </div>
      <div class="container mt-2">
        <h2 class="text-start text-muted fs-5 text">Cantidad:</h2>
        <div class="d-flex justify-content-center align-items-center">
          <div class="number-input">
            <button onclick="changeValue(-1)">&#8722;</button>
            <input type="number" id="number" value="1" min="1" max="100" readonly />
            <button onclick="changeValue(1)">&#43;</button>
          </div>
        </div>
      </div>
      <!-- Color del Producto -->

      <div class="container mb-4">
        <h2 class="text-muted fs-5 text">Color:</h2>
        <div class="radio-group">
          <?php
          $aux = 0;
          foreach ($producto['Data'][0]['Colores'] as $color) {
            ?>
            <input type="radio" id="option<?php echo $color['IdColor'] ?>" name="image"
              value="<?php echo $color['IdColor'] ?>" onclick="setColor('<?= $color['IdColor'] ?>')" <?php if ($aux == 0)
                     echo 'checked'; ?>>
            <label for="option<?php echo $color['IdColor'] ?>">
              <img src="data:image/png;base64,<?php echo $color['Imagen'] ?>"
                alt="Opción <?php echo $color['IdColor'] ?>">
            </label>
            <?php
            if ($aux == 0) {
              ?>
              <script>
                document.addEventListener('DOMContentLoaded', () => {
                  setColor('<?= $color['IdColor'] ?>');
                });
              </script>
              <?php $aux++;

            }
            ?>
          <?php } ?>

        </div>
      </div>
      <div class="container">
        <h2 class="text-start text-muted fs-5 text">Precio:</h2>
        <div class=" m-1">
          <p class="display-6 text-center mb-1">$
            <?= number_format($producto['Data'][0]['Precio'], 2, ',', '.') ?>
          </p>
          <p class="bg-warning text-center p-2 text-success">10% OFF Abonando en efectivo o transferencia</p>
          <p class="text-muted text-center mt-1 mw-50">Mismo precio en 3 cuotas de
            <span class="text-dark">
              $<?= number_format($producto['Data'][0]['Precio'] / 3, 2, ',', '.') ?>
            </span>
          </p>
        </div>
      </div>
      <div class="container mt-4">
        <div class="row m-1">
          <button id="btnComprarAhora" class="btn btn-primary me-2 p-3">Comprar Ahora</button>
        </div>
        <div class="row m-1">
          <button class="btn btn-dark p-3">Agregar al Carrito</button>
        </div>
        <script src="https://sdk.mercadopago.com/js/v2"></script>
      </div>
      <div class="container m-1 mt-3">
        <h2>Descripción</h2>
        <?php echo $producto['Data'][0]['Descripcion'] ?>
      </div>
    </div>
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
  let idColor = null;
  let color = null;
  function setColor(id) {
    idColor = id;
  }
  let cantidad = 1;
  function changeValue(delta) {
    const input = document.getElementById('number');
    const currentValue = parseInt(input.value) || 0;
    const min = parseInt(input.min) || -Infinity;
    const max = parseInt(input.max) || Infinity;

    const newValue = currentValue + delta;
    if (newValue >= min && newValue <= max) {
      input.value = newValue;
      cantidad = newValue;
    }
  }
  const btnComprar = document.getElementById('btnComprarAhora');
  function toggleDireccion() {
    const select = document.querySelector('select');
    const lblDireccion = document.getElementById('lblDireccion');
    const inpDireccion = document.getElementById('inpDireccion');
    if (select.value === 'Coordinar envio a domicilio') {
      lblDireccion.style.display = 'block';
      inpDireccion.style.display = 'block';
    } else {
      lblDireccion.style.display = 'none';
      inpDireccion.style.display = 'none';
    }
  }
  btnComprar.addEventListener('click', () => {
    if (idColor == null) {
      Swal.fire({
        icon: "error",
        title: "¡Debes seleccionar un color!",
      });
      return;
    }
    Swal.fire({
      title: "Datos del comprador",
      html: `
    <form style="display: flex;flex-direction: column;gap:10px;">
      <label style='width: 100%;text-align:start;'>Nombre Completo</label>
      <input id="inpNombre" type="text" placeholder="Nombre" style="padding: 5px;">
      
      <label style='width: 100%;text-align:start;'>Email</label>
      <input id="inpEmail" type="email" placeholder="Email" style="padding: 5px;">
      
      <label style='width: 100%;text-align:start;'>Teléfono</label>
      <input id="inpTelefono" type="text" placeholder="Número de teléfono" style="padding: 5px;">
      
      <label style='width: 100%;text-align:start;'>Entrega del Producto</label>
      <select id="slcEntrega" style="padding: 5px;">
        <option>Coordinar envio a domicilio</option>
        <option>Retiro por local</option>
      </select>
      
      <label style='width: 100%;text-align:start;' id="lblDireccion">Dirección</label>
      <input id="inpDireccion" type="text" placeholder="Dirección" style="padding: 5px;">
    </form>
  `,
      showCloseButton: true,
      showCancelButton: true,
      focusConfirm: false,
      confirmButtonText: 'Siguiente',
      cancelButtonText: 'Cancelar',
      didOpen: () => {
        window.inputs = {
          inpNombre: document.getElementById('inpNombre'),
          inpEmail: document.getElementById('inpEmail'),
          inpTelefono: document.getElementById('inpTelefono'),
          slcEntrega: document.getElementById('slcEntrega'),
          inpDireccion: document.getElementById('inpDireccion'),
        };

        // Manejar la visibilidad del campo dirección
        window.inputs.slcEntrega.addEventListener('change', () => {
          const mostrarDireccion = window.inputs.slcEntrega.value === 'Coordinar envio a domicilio';
          document.getElementById('lblDireccion').style.display = mostrarDireccion ? 'block' : 'none';
          window.inputs.inpDireccion.style.display = mostrarDireccion ? 'block' : 'none';
        });
      },
      preConfirm: () => {
        const { inpNombre, inpEmail, inpTelefono, slcEntrega, inpDireccion } = window.inputs;

        if (
          inpNombre.value.trim() === '' ||
          inpEmail.value.trim() === '' ||
          inpTelefono.value.trim() === '' ||
          (slcEntrega.value === 'Coordinar envio a domicilio' && inpDireccion.value.trim() === '')
        ) {
          Swal.showValidationMessage('Por favor, completa todos los campos obligatorios.');
          return false; // 🔥 Evita que se cierre el modal
        }

        // ✅ Retornar los valores si todo está completo
        return {
          nombre: inpNombre.value.trim(),
          email: inpEmail.value.trim(),
          telefono: inpTelefono.value.trim(),
          entrega: slcEntrega.value,
          direccion: inpDireccion.value.trim(),
        };
      }
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      console.log(window.inputs.inpNombre.value)
      if (result.isConfirmed) {
        const nombreProducto = '<?= $producto['Data'][0]['Nombre'] ?>';
        const index = 1;
        Swal.fire({
          title: "Detalles de la compra",
          html: `
          <form style="display: flex;flex-direction: column;gap:10px;">
            <div style="display: flex;gap: 10px;">
              <div>
                <img src="data:image/<?= $producto['Data'][0]['Archivos'][0]['Extension'] ?>;base64,<?= $producto['Data'][0]['Archivos'][0]['Base64'] ?>"
                alt="Imagen 1" class="img-fluid" style="width: 50px;">
              </div>
              <div style="display: flex;gap: 10px; align-items: center;">
                <h5 style="margin-bottom: 0px;">${nombreProducto} x ${cantidad}</h5>
                <img src="data:image/png;base64,<?= $producto['Data'][0]['Colores'][0]['Imagen'] ?>"
                alt="Opción <?= $producto['Data'][0]['Colores'][0]['IdColor'] ?>" style="width: 20px;height: 20px; border-radius: 100%;">
              </div>
            </div>
            <label style='width: 100%;text-align:start;'>Nombre Completo</label>
              <p style='width: 100%;text-align:start;'>${window.inputs.inpNombre.value}</p>
            <label style='width: 100%;text-align:start;'>Email</label>
              <p style='width: 100%;text-align:start;'>${window.inputs.inpEmail.value}</p>
            <label style='width: 100%;text-align:start;'>Telefono</label>
              <p style='width: 100%;text-align:start;'>${window.inputs.inpTelefono.value}</p>
            <label style='width: 100%;text-align:start;'>Entrega del Producto</label>
              <p style='width: 100%;text-align:start;'>${window.inputs.slcEntrega.value}</p>
            <label style='width: 100%;text-align:start;'>Direccion</label>
              <p style='width: 100%;text-align:start;'>${window.inputs.inpDireccion.value}</p>
            
            <div>
              <p style='width: 100%;text-align:start;'>
                <span style='color: red;'>*</span> Una vez realizada la compra le llegara un mail con la confirmacion del pago y nos pondremos en contacto para coordinar el envio o el retiro de su producto.
              </p>
            </div>
        
          </form>
          `,
          showCloseButton: true,
          showCancelButton: true,
          focusConfirm: false,
          confirmButtonText: 'Siguiente',
          cancelButtonText: 'Cancelar',
        }).then((result) => {
          /* Read more about isConfirmed, isDenied below */
          const body = {
            cliente: {
              nombre: window.inputs.inpNombre.value,
              email: window.inputs.inpEmail.value,
              telefono: window.inputs.inpTelefono.value,
              direccion: window.inputs.inpDireccion.value,
              entrega: window.inputs.slcEntrega.value,
            },
            productos: [
              {
                id_producto: '<?= $producto['Data'][0]['Id'] ?>',
                cantidad: cantidad,
                id_color: idColor,
              }
            ]
          }
          console.log(body);

          if (result.isConfirmed) {
            fetch("https://welderar.com/Api/MercadoPago/generateLink", {
              method: "POST",
              headers: {
                "Content-Type": "application/json"
              },
              body: JSON.stringify(body)
            }).then(response => response.json()).then(data => {
              console.log(data)
              window.location.href = data.Data.init_point;
            });
          } else if (result.isDenied) {
            Swal.fire("Error al generar el link de pago", "", "error");
          }
        });
      }
    });
  })
</script>
<style>
  .swal2-confirm {
    background-color: #0d6efd !important;
  }
</style>