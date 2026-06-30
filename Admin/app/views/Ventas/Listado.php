<?php
require '../../../app/app.php';
$ventas = callApi('ventas/obtener');
?>
<div>
  <div class='flyer'>
    <h1 class='titulo'>Ventas</h1>
    <div class='cont-menu-flayer'>

    </div>
  </div>
  <div class='contenedor-listado'>
    <table id='listado' class="table table-light table-hover table-striped" style="width: 100%;">
      <thead>
        <tr>
          <th>Acciones</th>
          <th>Cliente</th>
          <th>Detalle</th>
          <th>Estado</th>
        </tr>
      </thead>
      <tbody>
        <?php
        foreach ($ventas['Data'] as $venta) {
          // var_dump($res);
          ?>
          <tr>
            <td>
              <!-- <button class="btn btn-primary" onClick="Router('ventas/Editar',null, <?php echo $venta['Id'] ?>)">
            <i class="bi bi-pencil-square"></i>
          </button>
          <button class="btn btn-danger btn-eliminar" onClick="EliminarRegistro('<?php echo $venta['Id'] ?>')">
            <i class="bi bi-trash"></i>
          </button> -->
            </td>
            <td><?= $venta["NombreCliente"] ?></td>
            <td>
              <?php
              foreach ($venta['Detalle'] as $detalle) {
                echo "- " . $detalle['Producto'] . " (Cantidad: " . $detalle['Cantidad'] . ")<br>";
              }
              ?>
            </td>
            <td><?= $venta['Estado'] ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<script type="text/javascript">



</script>