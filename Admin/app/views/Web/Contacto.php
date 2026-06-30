<?php
  require '../../../app/app.php';

$Contacto = callApi("Contacto/obtener");
?>
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.core.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet"> <!-- Tema opcional --> <!-- Tema de Quill (opcional) -->

<div class='flyer'>
  <h1 class='titulo'>Contacto</h1>
  <div class='cont-menu-flayer'>

  </div>
</div>
<form id="form" class="contenedor-form">
  <div class="fila-form">
    <div class="columna-form">
      <div class="input">
        <label for="nombre">Telefono</label>
        <input type="text" name="telefono" value="<?php echo $Contacto['Data'][0]['Telefono'] ?? "" ?>">
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
      <div class="input">
        <label for="nombre">Email</label>
        <input type="text" name="email" value="<?php echo $Contacto['Data'][0]['Email'] ?? "" ?>">
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
      <div class="input">
        <label for="nombre">Whatsapp</label>
        <input type="text" name="whatsapp" value="<?php echo $Contacto['Data'][0]['Whatsapp'] ?? "" ?>">
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
      <div class="input">
        <label for="nombre">Instagram</label>
        <input type="text" name="instagram" value="<?php echo $Contacto['Data'][0]['Instagram'] ?? "" ?>">
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
    </div>
    <div class="columna-form" style="    display: flex;
    align-items: center;
    justify-content: end;">
      <button type="button" onclick="enviarForm('Contacto', 'editar')" class="btn btn-primary" style="margin:10px">Guardar</button>
    </div>
  </div>
</form>

<script type="text/javascript">
  
  
</script>