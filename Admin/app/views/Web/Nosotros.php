<?php
  require '../../../app/app.php';

$nosotros = callApi("nosotros/obtener");
?>
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.core.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet"> <!-- Tema opcional --> <!-- Tema de Quill (opcional) -->

<div class='flyer'>
  <h1 class='titulo'>Web Nosotros</h1>
  <div class='cont-menu-flayer'>
  </div>
</div>
<form id="form" class="contenedor-form">
  <div class="fila-form">
    <div class="columna-form">
      <div class="input">
        <label for="nombre">Titulo</label>
        <input type="text" name="titulo" value="<?php echo $nosotros['Data'][0]['Titulo'] ?? "" ?>">
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
      <div class="input" style="display:block">
        <label for="nombre">Descripcion</label>
        <input type="hidden" name="descripcion" id="inpDescripcion">
         <div id="editor">
          <?php echo $nosotros['Data'][0]['Descripcion'] ?? "" ?>
        </div>
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form" >
      <div class="input-file">
        <div class="contenedor-preview-img" id="cont-preview">
        </div>
        <div class="button-file">
          <input type="file" name="imagenes" id="inputImg" onChange="FileChange2()">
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
      <button type="button" onclick="enviarForm('nosotros', 'editar')" class="btn btn-primary" style="margin:10px">Guardar</button>
    </div>

  </div>
</form>

<script type="text/javascript">
    const modules = {
      toolbar: {
        container: [
          [{"header": "1"}, {"header": "2"}, "blockquote"],
          ["bold", "italic", "underline", "link"],
          [{"list": "ordered"}, {"list": "bullet"}, {"indent": "-1"}, {"indent": "+1"}],
          ["clean"], // Limpia el formato del texto
        ],
      },
    };

    const formats = [
      "header", "font", "size",
      "bold", "italic", "underline",
      "list", "bullet", "indent",
      "link",
      "blockquote",
      "color", "background",
    ];
    const quill = new Quill('#editor', {
            theme: 'snow', // Cambia a 'bubble' o 'core' si deseas otro tema
            // modules:modules,
            // formats:formats,
            oninput: ()=>{}
          });
    quill.on('text-change', function(delta, oldDelta, source) {
        const textoPlano = quill.getText();        // Texto plano
        const html = quill.root.innerHTML;         // HTML completo
        document.getElementById("inpDescripcion").value = html
    });
    const html = quill.root.innerHTML; // Obtener el HTML del editor
    document.getElementById("inpDescripcion").value = html;  // Asignar al campo input
   setFiles([
          {
            Extension: "png",
            File: "<?php echo $nosotros['Data'][0]['Imagen'];?>",
            Orden: "1",
          },
        ])
   
    
</script>