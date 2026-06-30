<?php
require '../../../app/app.php';

$color = null;

if (isset($_GET['Id'])) {
  $color = callApi("colores/obtenerTodos", "POST", ['id' => $_GET['Id']]);
}
?>
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.core.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet"> <!-- Tema opcional -->
<!-- Tema de Quill (opcional) -->

<div class='flyer'>
  <h1 class='titulo'><?php echo isset($_GET['Id']) ? 'Editar' : 'Nuevo' ?> Color</h1>
  <div class='cont-menu-flayer'>
    <div class='cont-menu-icon-flayer' onClick="Router('Colores/Listado')">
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
    <div class='cont-menu-icon-flayer' onClick="Router('Colores/Nuevo')">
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
<form id="form" class="contenedor-form">
  <div class="fila-form">
    <div class="columna-form">
      <div class="input">
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" value="<?php echo $color['Data'][0]['Nombre'] ?? "" ?>">
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
      <div class="input-file">
        <div class="contenedor-preview-img" id="cont-preview">
        </div>
        <div class="button-file">
          <input type="file" name="imagenes" id="inputImg" onChange="FileChange2()">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-upload" width="32" height="32"
            viewBox="0 0 24 24" stroke-width="1.5" stroke="#ffffff" fill="none" stroke-linecap="round"
            stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
            <path d="M7 9l5 -5l5 5" />
            <path d="M12 4l0 12" />
          </svg>
          <label for="">Imagenes</label>
        </div>
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
      <div class="input">
        <label for="nombre">Estado</label>
        <select name="estado" id="">
          <option value="0" <?php echo isset($color['Data'][0]['Estado']) && $color['Data'][0]['Estado'] == 0 ? "selected" : "" ?>>Inactivo</option>
          <option value="1" <?php echo isset($color['Data'][0]['Estado']) && $color['Data'][0]['Estado'] == 1 ? "selected" : "" ?>>Activo</option>
        </select>
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
    </div>
    <div class="columna-form" style="    display: flex;
    align-items: center;
    justify-content: end;">
      <button type="button" onclick="enviarForm('colores', '<?php echo isset($_GET['Id']) ? 'editar' : 'insertar' ?>')"
        class="btn btn-primary" style="margin:10px">Guardar</button>
      <br>
      <button type="button" onclick="Router('Colores/Listado')" class="btn btn-danger"
        style="margin:10px">Cancelar</button>
    </div>

  </div>
  <input type="hidden" name="id" value="<?php echo $_GET['Id'] ?? '' ?>">
</form>

<script type="text/javascript">
  setFiles([
    {
      Extension: "png",
      File: "<?php echo $color['Data'][0]['Imagen']; ?>",
      Orden: "1",
    },
  ])
</script>