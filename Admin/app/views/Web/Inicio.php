<?php
  require '../../../app/app.php';

$Inicio = callApi("Inicio/obtener");
?>
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.core.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet"> <!-- Tema opcional --> <!-- Tema de Quill (opcional) -->

<div class='flyer'>
  <h1 class='titulo'>Web Inicio</h1>
  <div class='cont-menu-flayer'>

  </div>
</div>
<form id="form" class="contenedor-form"> 
  <div class="fila-form">
    <div class="columna-form">
      <div class="input">
        <label for="nombre">Titulo</label>
        <input type="text" name="titulo" value="<?php echo $Inicio['Data'][0]['Titulo'] ?? "" ?>">
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
    </div>
    <div class="columna-form" style="    display: flex;
    align-items: center;
    justify-content: end;">
      <button type="button" onclick="enviarForm('Inicio', 'editar')" class="btn btn-primary" style="margin:10px">Guardar</button>
    </div>
  </div>
</form>

<script type="text/javascript">
  
  
</script>