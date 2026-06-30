<?php
  require '../../../app/app.php';

$producto = null;

if(isset($_GET['Id'])){
  // echo $_GET['Id'];
  $producto  = callApi("productos/obtenerId","POST",['id' => $_GET['Id']])['Data'][0];

}

  $categorias = callApi("categorias/obtenerTodas")['Data'];
  $colores = callApi("colores/obtenerTodos")['Data'];
  $archivos = [];
  if(isset($_GET['Id'])){
    $archivos = callApi("archivos/obtener","POST",['idProducto' => $_GET['Id']])['Data'];
  }
  // var_dump($producto);
?>
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.core.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet"> <!-- Tema opcional --> <!-- Tema de Quill (opcional) -->

<div class='flyer'>
  <h1 class='titulo'><?php echo isset($_GET['Id']) ? 'Editar' : 'Nuevo' ?> Producto</h1>
  <div class='cont-menu-flayer'>
    <div class='cont-menu-icon-flayer' onClick="Router('Productos/Listado')">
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
    <div class='cont-menu-icon-flayer' onClick="Router('Productos/Nuevo')">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-square-rounded-plus" width="32" height="32" viewBox="0 0 24 24" stroke-width="1.5" stroke="#000000" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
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
        <input type="text" name="nombre" value="<?php echo $producto['Nombre'] ?? "" ?>">
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
      <div class="input" style="display:block">
        <label for="">Descripcion</label>
        <input type="hidden" name="descripcion" id="inpDescripcion">
        <div id="editor">
          <?php echo $producto['Descripcion'] ?? "" ?>
        </div>
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
      <div class="input">
        <label for="nombre">Categorias</label>
        <select name="categorias" multiple="multiple" id="categorias">
          <?php foreach($categorias as $categoria){?>
            <option 
              value="<?php echo $categoria['Id'] ?>" 
              <?php echo (isset($producto['Categorias']) && in_array($categoria['Id'], array_column($producto['Categorias'], 'IdCategoria'))) ? 'selected' : ''; ?>
               >
              <?php echo $categoria['Nombre'] ?>
            </option>
          <?php } ?>
        </select>
      </div>
    </div>
    <div class="columna-form">
      <div class="input">
        <label for="nombre">Colores</label>
        <select name="colores" multiple="multiple" id="colores">
          <?php ?>
          <?php foreach($colores as $color){?>
            <option 
              value="<?php echo $color['Id'] ?>"
              data-image="<?php echo $color['Imagen'] ?>"
              <?php echo (isset($producto['Colores']) && in_array($color['Id'], array_column($producto['Colores'], 'IdColor'))) ? 'selected' : ''; ?>
              >
              <?php echo $color['Nombre'] ?>
            </option>
          <?php } ?>
        </select>
      </div>
    </div>
  </div>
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
          <label for="">Imagen / Video</label>
        </div>
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
      <div class="input">
        <label for="id">Precio</label>
        <input type="text" name="precio" oninput="formatInputDecimal(this)" value="<?php echo $producto['Precio'] ?? "" ?>">
      </div>
    </div>
    <div class="columna-form">
      <div class="input">
        <label for="id">Descuento</label>
        <input type="text" name="descuento" oninput="formatInputDecimal(this)" value="<?php echo $producto['Descuento'] ?? "" ?>">
      </div>
    </div>
  </div>
  <div class="fila-form">
    <div class="columna-form">
    </div>
    <div class="columna-form" style="    display: flex;
    align-items: center;
    justify-content: end;">
      <button type="button" onclick="enviarForm('productos', '<?php echo isset($_GET['Id']) ? 'editar' : 'insertar' ?>')" class="btn btn-primary" style="margin:10px">Guardar</button>
      <br>
      <button type="button" onclick="Router('Productos/Listado')" class="btn btn-danger" style="margin:10px">Cancelar</button>
    </div>

  </div>
  <input type="hidden" name="id" value="<?php echo $_GET['Id'] ?? '' ?>">
</form>
<?php 
  // echo "<pre>";
  // var_dump($archivos);
  // echo "</pre>";
?>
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
            oninput: ()=>{console.log("asd")}
          });
    quill.on('text-change', function(delta, oldDelta, source) {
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
      const imgSrc = $(option.element).data('image') ? "data:image/png;base64,"+$(option.element).data('image') : "https://via.placeholder.com/150";
      const $option = $(
        `<span><img src="${imgSrc}" style="width: 25px; height: 25px; margin-right: 8px;" /> <span>${option.text}</span></span>`
      );
      return $option;
    }
   setFiles([
        <?php foreach($archivos as $archivo){?>
          {
            Extension: "<?php echo $archivo['Extension'];?>",
            File: "<?php echo $archivo['Base64'];?>",
            Orden: "<?php echo $archivo['Orden'];?>",
          },
          <?php }?>
        ])

    
</script>