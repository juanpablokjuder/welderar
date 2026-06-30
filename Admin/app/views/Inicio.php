<?php
require '../app.php';


$visitas = callApi('Visita/countTodos');
// var_dump($visitas);
?>
<div>
  <div class='flyer'>
    <h1 class='titulo'>Panel de administracion</h1>
    <div class='cont-menu-flayer'>
      <div class='cont-menu-icon-flayer'></div>
      <div class='cont-menu-icon-flayer'></div>
      <div class='cont-menu-icon-flayer'></div>
      <div class='cont-menu-icon-flayer'></div>
    </div>
  </div>
  <?php
  // var_dump($_SESSION['usuario']); 
  ?>
  <div class="container-inicio">
    <div class="card">
      <span class="bigNumber">0</span>
      <span>Ventas</span>
    </div>
    <div class="card">

    </div>
    <div class="card">
      <span class="bigNumber"><?= $visitas['Data'][0]['Visitas'] ?></span>
      <span>Visitas</span>
    </div>
    <div class="card">

    </div>
  </div>
</div>