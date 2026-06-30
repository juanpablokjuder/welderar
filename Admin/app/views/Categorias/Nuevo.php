<?php
require '../../../app/app.php';

$categoria = null;

if (isset($_GET['Id'])) {
  $categoria = callApi("categorias/obtenerTodas", "POST", ['id' => $_GET['Id']]);
}
?>
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.core.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet"> <!-- Tema opcional -->
<!-- Tema de Quill (opcional) -->

<div class='flyer'>
  <h1 class='titulo'><?php echo isset($_GET['Id']) ? 'Editar' : 'Nueva' ?> Categoria</h1>
  <div class='cont-menu-flayer'>
    <div class='cont-menu-icon-flayer' onClick="Router('Categorias/Listado')">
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
    <div class='cont-menu-icon-flayer' onClick="Router('Categorias/Nuevo')">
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
        <input type="text" name="nombre" value="<?php echo $categoria['Data'][0]['Nombre'] ?? "" ?>">
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
      <div class="input">
        <label for="titulo">Titulo</label>
        <input type="text" name="titulo" value="<?php echo $categoria['Data'][0]['Titulo'] ?? "" ?>">
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
      <div class="input">
        <label for="nombre">Inicio</label>
        <select name="inicio" id="">
          <option value="0" <?php echo isset($categoria['Data'][0]['Inicio']) && $categoria['Data'][0]['Inicio'] == 0 ? "selected" : "" ?>>No</option>
          <option value="1" <?php echo isset($categoria['Data'][0]['Inicio']) && $categoria['Data'][0]['Inicio'] == 1 ? "selected" : "" ?>>Si</option>
        </select>
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
      <div class="input">
        <label for="nombre">Estado</label>
        <select name="estado" id="">
          <option value="0" <?php echo isset($categoria['Data'][0]['Estado']) && $categoria['Data'][0]['Estado'] == 0 ? "selected" : "" ?>>Inactivo</option>
          <option value="1" <?php echo isset($categoria['Data'][0]['Estado']) && $categoria['Data'][0]['Estado'] == 1 ? "selected" : "" ?>>Activo</option>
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
      <button type="button"
        onclick="enviarForm('categorias', '<?php echo isset($_GET['Id']) ? 'Editar' : 'Insertar' ?>')"
        class="btn btn-primary" style="margin:10px">Guardar</button>
      <br>
      <button type="button" onclick="Router('Categorias/Listado')" class="btn btn-danger"
        style="margin:10px">Cancelar</button>
    </div>

  </div>
  <input type="hidden" name="id" value="<?php echo $_GET['Id'] ?? '' ?>">
</form>

<script type="text/javascript">
  const modules = {
    toolbar: {
      container: [
        [{ "header": "1" }, { "header": "2" }, "blockquote"],
        ["bold", "italic", "underline", "link"],
        [{ "list": "ordered" }, { "list": "bullet" }, { "indent": "-1" }, { "indent": "+1" }],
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
    oninput: () => { console.log("asd") }
  });
  quill.on('text-change', function (delta, oldDelta, source) {
    const textoPlano = quill.getText();        // Texto plano
    const html = quill.root.innerHTML;         // HTML completo
    document.getElementById("inpDescripcion").value = html
  });
  const html = quill.root.innerHTML; // Obtener el HTML del editor
  document.getElementById("inpDescripcion").value = html;  // Asignar al campo input
  $('#colores').select2({
    // placeholder: "Selecciona uno o varios Colores",
    allowClear: false,
    templateResult: formatOption,
    templateSelection: formatOption
  });
  $('#categorias').select2({
    // placeholder: "Selecciona uno o varios Colores",
    allowClear: false
  });
  function formatOption(option) {
    if (!option.id) {
      return option.text; // Retorna solo el texto si no hay id (placeholder)
    }

    // Obtiene la URL de la imagen del atributo data-image
    const imgSrc = $(option.element).data('image');
    const $option = $(
      `<span><img src="${imgSrc}" style="width: 25px; height: 25px; margin-right: 8px;" /> <span>${option.text}</span></span>`
    );
    return $option;
  }

</script>