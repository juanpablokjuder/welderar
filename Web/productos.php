<?php
require "app/app.php";

$productos = callApi("Productos/obtener");
$categorias = callApi("Categorias/obtener");
$colores = callApi("Colores/obtener");


html("Werlderar | Productos")
    ?>
<div class="container mt-5">
    <div class="row">
        <div class="col-12 col-md-3 filtros">
            <h4>Filtros</h4>
            <!-- Filtro por nombre -->
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre del producto</label>
                <input type="text" id="nombre" class="form-control" onkeypress="filtrar()"
                    placeholder="Buscar producto">
            </div>
            <!-- Filtro por categoría -->
            <div class="mb-3">
                <label for="categoria" class="form-label">Categoría</label>
                <select id="categoria" class="form-select" onchange="filtrar()">
                    <option value="">Seleccionar categoría</option>
                    <?php foreach ($categorias['Data'] as $categoria) { ?>
                        <option value="<?php echo $categoria['Id'] ?>"><?php echo $categoria['Nombre'] ?></option>
                    <?php } ?>
                </select>
            </div>
            <!-- Filtro por color -->
            <div class="mb-3">
                <label for="color" class="form-label">Color</label>
                <select id="color" class="form-select" onchange="filtrar()">
                    <option value="">Seleccionar color</option>
                    <?php foreach ($colores['Data'] as $color) { ?>
                        <option value="<?php echo $color['Id'] ?>">
                            <img src="https://www.shutterstock.com/image-vector/image-icon-600nw-211642900.jpg"
                                alt="imgColor">
                            <?php echo $color['Nombre'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <!-- Filtro por precio (rango doble) -->
            <!-- <div class="mb-3">
                    <label for="precio" class="form-label">Precio</label>
                    <input type="text" id="range-slider" name="range" />
                    <p>Rango seleccionado: <span id="selected-range"></span></p>
                    <p class="precio-rango">Precio: $<span id="precioMinValue">0</span> - $<span id="precioMaxValue">1000</span></p>
                </div> -->
            <!-- Filtro de envío gratis -->
            <!-- <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="envioGratis">
                    <label class="form-check-label" for="envioGratis">Envío gratis</label>
                </div> -->
            <button class="btn btn-primary" id="aplicarFiltros">Aplicar filtros</button>
        </div>
        <div class="col-12 col-md-9">
            <h4>Productos</h4>
            <div id="productosGrid" class="row">
                <?php foreach ($productos['Data'] as $producto) { ?>
                    <a href="producto?id=<?php echo $producto['Id'] ?>" class="col-md-4 mb-4"
                        data-categoria='<?php echo json_encode($producto["Categorias"]); ?>'
                        data-color='<?php echo json_encode($producto["Colores"]); ?>' data-precio="500">
                        <div class="card" data-envio="true">
                            <img src="<?= $producto['Archivo'] ? $producto['Archivo'] : "https://via.placeholder.com/150" ?>"
                                class="card-img-top" alt="Producto 1">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $producto['Nombre'] ?></h5>
                                <p class="card-text">$<?= number_format($producto['Precio'], 2, ',', '.') ?></p>
                            </div>
                        </div>
                    </a>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<?php footer(); ?>
<script>
    $(document).ready(function () {
        $("#range-slider").ionRangeSlider({
            type: "double",
            min: 0,
            max: 100,
            from: 20,
            to: 80,
            grid: true,
        });
    });
    function formatOption(option) {
        if (!option.id) {
            return option.text; // Retorna solo el texto si no hay id (placeholder)
        }
        $('#colores').select2({
            // placeholder: "Selecciona uno o varios Colores",
            allowClear: false,
            templateResult: formatOption,
            templateSelection: formatOption
        });


</script>
<script>
        // Función para aplicar filtros
        const filtrar = () => {
            const nombre = document.getElementById('nombre').value.toLowerCase();
            const categoria = document.getElementById('categoria').value;
            const color = document.getElementById('color').value;
            // const precioMin = 0// parseInt(document.getElementById('precioMin').value);
            // const precioMax = 100000// parseInt(document.getElementById('precioMax').value);
            // const envioGratis = document.getElementById('envioGratis').checked;

            const productos = document.querySelectorAll('#productosGrid .col-md-4');

            productos.forEach(function (producto) {
                let match = true;
                const productoNombre = producto.querySelector('.card-title').textContent.toLowerCase();
                const productoCategoria = JSON.parse(producto.getAttribute('data-categoria'));
                const productoColor = JSON.parse(producto.getAttribute('data-color'));

                // const productoPrecio = parseInt(producto.getAttribute('data-precio'));
                // const productoEnvio = producto.getAttribute('data-envio') === 'true';

                if (nombre && !productoNombre.includes(nombre)) {
                    match = false;
                }
                if (categoria && !productoCategoria.some(item => item.IdCategoria == categoria)) {
                    match = false;
                }
                if (color && !productoColor.some(item => item.IdColor == color)) {
                    match = false;
                }
                // if (productoPrecio < precioMin || productoPrecio > precioMax) {
                //     match = false;
                // }
                // if (envioGratis && !productoEnvio) {
                //     match = false;
                // }

                // Mostrar o ocultar el producto
                producto.style.display = match ? '' : 'none';
            });
        };

        // Mostrar valores del rango de precio
        document.getElementById('precioMin').addEventListener('input', function () {
            document.getElementById('precioMinValue').textContent = this.value;
        });
        document.getElementById('precioMax').addEventListener('input', function () {
            document.getElementById('precioMaxValue').textContent = this.value;
        });

        // Inicializar los valores al cargar
        document.getElementById('precioMinValue').textContent = document.getElementById('precioMin').value;
        document.getElementById('precioMaxValue').textContent = document.getElementById('precioMax').value;
</script>
<style>
    /* Cambiar el color de la barra */
    .irs {
        background: #fff;
        /* Color de fondo de la barra */
    }

    .irs .irs-from,
    .irs .irs-to {
        background-color: #007bff;
    }

    .irs .irs-to:before,
    .irs .irs-from:before {
        border-top-color: #007bff;
    }

    .irs--flat .irs-handle>i:first-child {
        background-color: #007bff;
    }

    /* Cambiar el color de la barra activa */
    .irs .irs-bar {
        background: #007bff;
        /* Color de la barra de rango (azul) */
    }

    /* Cambiar el color del thumb (control deslizante) */
    /* .irs .irs-slider {
    background: #007bff; /* Color del control deslizante (azul) 
    } */

    /* Cambiar el color del thumb cuando se selecciona 
    .irs .irs-slider:active,
    .irs .irs-slider:hover {
    background: #0056b3; /* Color cuando se está deslizando o al pasar el mouse (azul más oscuro) */
    /* } */

    .irs .irs-grid {
        background: #fff;
        /* Color de la cuadrícula (opcional) */
    }
</style>
<style>
    .wrapper {
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }

    .m-b-50 {
        margin-bottom: 50px;
    }

    .m-b-20 {
        margin-bottom: 20px;
    }

    .m-t-50 {
        margin-top: 50px;
    }

    .p-l-r {
        padding: 0 30px;
    }

    /* -------------------------------------------------------------------------
   begin Style-3
 * ------------------------------------------------------------------------- */
    .tooltipdiv {
        display: block;
        position: absolute;
        bottom: 35px;
        left: 50%;
        transform: translateX(-50%);
        border: 1px solid #D9D9D9;
        border-radius: 3px;
        background: #fff;
        color: #000;
        padding: 5px;
        text-align: center;
        white-space: nowrap;
    }

    .noUi-value {
        margin-top: 10px;
    }

    /* 
</style>
<style>
    /* Padding a la izquierda de los filtros en dispositivos de escritorio */
    @media (min-width: 992px) {
        .filtros {
            padding-left: 20px;
        }
    }

    /* Estilo para mostrar el rango de precios seleccionado */
    .precio-rango {
        margin-top: 10px;
    }

    .list-view .card {
        display: flex;
        flex-direction: row;
        align-items: center;
    }

    .list-view .card-img-top {
        width: 150px;
        height: 150px;
        object-fit: cover;
        margin-right: 15px;
    }

    /* Estilos para espaciar la sección de productos */
    #productos {
        margin: 0 auto;
        max-width: 1200px;
    }

    /* Botón de alternancia entre vistas */
    .view-button {
        margin-right: 10px;
    }
</style>