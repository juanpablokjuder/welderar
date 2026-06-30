<?php
  require '../../../app/app.php';

$banners = callApi("banner/obtener");
?>
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.core.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet"> <!-- Tema opcional --> <!-- Tema de Quill (opcional) -->

<div class='flyer'>
  <h1 class='titulo'>Web Banners</h1>
  <div class='cont-menu-flayer'>
  </div>
</div>
<form id="form" class="contenedor-form">
  <div class="fila-form">
    <div class="columna-form" >
      <div class="input-file">
        <div class="contenedor-preview-img" id="cont-preview">
        </div>
        <div class="button-file">
          <input type="file" name="imagenes" id="inputImg" multiple onChange="FileChange()">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-upload" width="32" height="32" viewBox="0 0 24 24" stroke-width="1.5" stroke="#ffffff" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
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
    </div>
    <div class="columna-form" style="    display: flex;
    align-items: center;
    justify-content: end;">
      <button type="button" onclick="enviarForm('banner', 'editar')" class="btn btn-primary" style="margin:10px">Guardar</button>
    </div>

  </div>
</form>

<script type="text/javascript">
   
   setFiles([
        <?php foreach($banners['Data'] as $banner){?>
          {
            Extension: "png",
            File: "<?php echo $banner['Imagen'];?>",
            Orden: "<?php echo $banner['Orden'];?>",
          },
          <?php }?>
        ])

    
</script>