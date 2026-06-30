<?php
  require '../../../app/app.php';
  $preguntas = callApi("preguntasFrecuentes/obtener");
?>
<div>
<div class='flyer'>
  <h1 class='titulo'>Preguntas Frecuentes</h1>
  <div class='cont-menu-flayer'>
    <div class='cont-menu-icon-flayer' onClick="Router('Web/Preguntas')">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-list" width="25" height="25" viewBox="0 0 24 24" stroke-width="1.5" stroke="#000000" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M9 6l11 0" />
        <path d="M9 12l11 0" />
        <path d="M9 18l11 0" />
        <path d="M5 6l0 .01" />
        <path d="M5 12l0 .01" />
        <path d="M5 18l0 .01" />
      </svg>
    </div>
    <div class='cont-menu-icon-flayer' onClick="Router('Web/Pregunta')">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-square-rounded-plus" width="32" height="32" viewBox="0 0 24 24" stroke-width="1.5" stroke="#000000" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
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
        <th>Pregunta</th>
        <th>Orden</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php 
        foreach($preguntas['Data'] AS $pregunta){
          // var_dump($res);
      ?>
      <tr>
        <td>
          <button class="btn btn-primary" onClick="Router('Web/Pregunta',null, <?php echo $pregunta['Id'] ?>)">
            <i class="bi bi-pencil-square"></i>
          </button>
          <button class="btn btn-danger">
            <i class="bi bi-trash"></i>
          </button>
        </td>
        <td><?php echo $pregunta["Pregunta"] ?></td>
        <td><?php echo $pregunta["Orden"] ?></td>
        <td></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</div>
<script>
  // console.log('asd')
  // let table = new DataTable('#listado');
</script>