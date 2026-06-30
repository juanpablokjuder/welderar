<?php
require "app/app.php";
html("Werlderar | Compra");
$carrito = new Carrito();
?>
<div class="carrito-page">
  <div class="carrito-header">
    <h1>Carrito de Compras</h1>
  </div>

  <form method="POST" class="carrito-layout">

    <!-- ── Columna izquierda: listado de productos ── -->
    <div class="carrito-productos">
      <?php
      $total = 0;
      $subtotal = 0;
      $carrito->vaciarCarrito();
      $carrito->agregarProducto(40, 3, 2);
      $carrito->agregarProducto(40, 3, 2);
      $items = $carrito->obtenerProductos();
      $inputIndex = 0;

      foreach ($items as $item):
        $producto = $carrito->obtenerProductosPorId($item['idProducto']);
        $itemTotal = $producto["Precio"] * $item['cantidad'];
        $subtotal += $itemTotal;
        $inputIndex++;
        $inputId = 'qty_' . $inputIndex;
        ?>
        <div class="carrito-card">
          <img
            src="data:image/<?php echo $producto["Archivos"][0]['Extension'] ?>;base64,<?php echo $producto["Archivos"][0]['Base64'] ?>"
            alt="<?php echo htmlspecialchars($producto['Nombre']) ?>" class="carrito-card__img">

          <div class="carrito-card__body">
            <p class="carrito-card__nombre"><?php echo htmlspecialchars($producto["Nombre"]) ?></p>

            <div class="carrito-card__color-wrap">
              <?php foreach ($producto['Colores'] as $color):
                if ($color['IdColor'] == $item['color']): ?>
                  <img src="data:image/png;base64,<?php echo $color['Imagen'] ?>" alt="Color <?php echo $color['IdColor'] ?>"
                    class="carrito-card__color-dot" title="Color seleccionado">
                <?php endif; endforeach; ?>
            </div>

            <div class="carrito-card__footer">
              <span class="carrito-card__pu">P/U: $<?php echo price($producto["Precio"]) ?></span>

              <div class="number-input">
                <button type="button" onclick="changeValue(-1, '<?php echo $inputId ?>')">&#8722;</button>
                <input type="number" id="<?php echo $inputId ?>" value="<?php echo $item['cantidad'] ?>" min="1" max="100"
                  readonly />
                <button type="button" onclick="changeValue(1, '<?php echo $inputId ?>')">&#43;</button>
              </div>

              <span class="carrito-card__subtotal">$<?php echo price($itemTotal) ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div><!-- /carrito-productos -->

    <!-- ── Columna derecha: resumen del pedido ── -->
    <aside class="carrito-resumen">
      <div class="carrito-resumen__card">
        <h2 class="carrito-resumen__titulo">Resumen del pedido</h2>

        <div class="carrito-resumen__linea">
          <span>Subtotal</span>
          <span>$<?php echo price($subtotal) ?></span>
        </div>
        <div class="carrito-resumen__linea">
          <span>Envío</span>
          <span class="text-success">A calcular</span>
        </div>

        <hr class="carrito-resumen__divider">

        <div class="carrito-resumen__total">
          <span>Total</span>
          <span>$<?php echo price($subtotal) ?></span>
        </div>

        <a href="compra" class="carrito-resumen__btn">
          Continuar compra
        </a>

        <a href="productos" class="carrito-resumen__link">
          ← Seguir comprando
        </a>
      </div>
    </aside>

  </form>

  <!-- Barra fija mobile con total + botón -->
  <div class="carrito-mobile-bar">
    <div class="carrito-mobile-bar__total">
      Total: <strong>$<?php echo price($subtotal) ?></strong>
    </div>
    <a href="compra" class="carrito-mobile-bar__btn">Continuar compra</a>
  </div>
</div>

<?php footer(); ?>

<script>
  function changeValue(delta, name) {
    const input = document.getElementById(name);
    const currentValue = parseInt(input.value) || 0;
    const min = parseInt(input.min) || 1;
    const max = parseInt(input.max) || Infinity;
    const newValue = currentValue + delta;
    if (newValue >= min && newValue <= max) {
      input.value = newValue;
    }
  }
</script>