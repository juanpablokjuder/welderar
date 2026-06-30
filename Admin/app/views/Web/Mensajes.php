<?php
  require '../../../app/app.php';
    $Mensajes = callApi("Mensaje/obtener");

?>
<div>
<div class='flyer'>
  <h1 class='titulo'>Mensajes</h1>
  <div class='cont-menu-flayer'>
  </div>
</div>
<div class='contenedor-listado'>
  <table id='listado' class="table table-light table-hover table-striped" style="width: 100%;">
    <thead>
      <tr>
        <th>Acciones</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Fecha</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php 
        foreach($Mensajes['Data'] AS $Mensaje){
          // var_dump($res);
      ?>
      <tr>
        <td>
          <button class="btn btn-warning" onClick="popUpMensaje('<?php echo $Mensaje["Nombre"] ?>','<?php echo $Mensaje["Mensaje"] ?>')">
            <i class="bi bi-eye text-light"></i>
          </button>
        </td>
        <td><?php echo $Mensaje["Nombre"] ?></td>
        <td><?php echo $Mensaje["Email"] ?></td>
        <td><?php echo $Mensaje["Fecha"] ?></td>
        <td></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</div>

<script type="text/javascript">

    // const popUpMensaje = (nombre, mensaje) =>{
    //     Swal.fire({
    //       title: `Mensaje de ${nombre}`,
    //       text: mensaje,
    //       icon: 'info',
    //       confirmButtonText: 'Aceptar'
    //     })
    // }


</script>