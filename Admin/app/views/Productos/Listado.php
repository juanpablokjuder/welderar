<?php
require '../../../app/app.php';
$productos = callApi("productos/listado");
?>
<script>

  window.eliminar = function (id, nombre) {
    Swal.fire({
      title: "¿Desea eliminar el producto " + nombre + "?",
      showCancelButton: true,
      confirmButtonText: "Eliminar",
      cancelButtonText: `Cancelar`,
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        callApi("Productos/eliminar", "POST", {
          id: id
        }).then(res => {
          console.log(res);
          if (!res.ok) {
            Swal.fire('Error al eliminar el producto', '', 'error')
          }
        }).then(res => {
          Swal.fire('Producto eliminado', '', 'success')
          Router('Productos/Listado')
          console.log(res);
        }).catch(err => {
          console.log(err);
          Swal.fire('Error al eliminar el producto', '', 'error')
        });
      }
    });
  }
</script>
<div>
  <div class='flyer'>
    <h1 class='titulo'>Productos</h1>
    <div class='cont-menu-flayer'>
      <div class='cont-menu-icon-flayer' onClick="Router('Productos/Listado')">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-list" width="25" height="25"
          viewBox="0 0 24 24" stroke-width="1.5" stroke="#000000" fill="none" stroke-linecap="round"
          stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none" />
          <path d="M9 6l11 0" />
          <path d="M9 12l11 0" />
          <path d="M9 18l11 0" />
          <path d="M5 6l0 .01" />
          <path d="M5 12l0 .01" />
          <path d="M5 18l0 .01" />
        </svg>
      </div>
      <div class='cont-menu-icon-flayer' onClick="Router('Productos/Nuevo')">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-square-rounded-plus" width="32"
          height="32" viewBox="0 0 24 24" stroke-width="1.5" stroke="#000000" fill="none" stroke-linecap="round"
          stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none" />
          <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
          <path d="M15 12h-6" />
          <path d="M12 9v6" />
        </svg>
      </div>
    </div>
  </div>
  <div class='contenedor-listado'>
    <table id='listado' class="table table-light table-hover table-striped" style="width: 100%;">
      <thead>
        <tr>
          <th>Acciones</th>
          <th>Nombre</th>
          <th>Portada</th>
        </tr>
      </thead>
      <tbody>
        <?php
        foreach ($productos['Data'] as $producto) {
          // var_dump($res);
          ?>
          <tr>
            <td>
              <button class="btn btn-primary" onClick="Router('Productos/Editar',null, <?php echo $producto['Id'] ?>)">
                <i class="bi bi-pencil-square"></i>
              </button>
              <button class="btn btn-danger" onclick="eliminar('<?= $producto['Id'] ?>', '<?= $producto['Nombre'] ?>')">
                <i class="bi bi-trash"></i>
              </button>
            </td>
            <td><?php echo $producto["Nombre"] ?></td>
            <td><img src="data:image/png;base64, <?php echo $producto['Base64'] ?>" alt="asd"></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>