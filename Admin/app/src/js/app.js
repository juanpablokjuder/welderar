// var menu = document.getElementById('bar-menu-icon');
// var menuText = document.getElementById('bar-menu-text')
// var contenedor = document.getElementById('contenedor')
// menu.addEventListener("mouseover", function(event) {
//   menuText.classList.add('menuVisible')
//   contenedor.classList.add('menuVisible')
//   console.log('abrir')
// });
// contenedor.addEventListener("mouseover", function(event) {
//     if(true)menuText.classList.remove('menuVisible')
//     console.log('cerrar')
// });
const API_URL = "https://welderar.com/Api/";
function Menu(){
  var menu = document.getElementById('nav-bar')
  var contenedor = document.getElementById('contenedor')
  menu.classList.toggle('Menu');
  contenedor.classList.toggle('Menu')
}
function VerNoti(){
  var menu = document.getElementById('nav-noti')
  var contenedor = document.getElementById('contenedor')
  menu.classList.toggle('Menu-Noti');
  contenedor.classList.toggle('Menu-Noti')
}
function selectMenu(input){
  if (input != null){
  $('.cont-menu-boton').removeClass('activo');
  input.classList.add('activo')
  }
}
function Router(Archivo, input = null, params = null){
  var URL = '/Admin/app/views/'+Archivo+'.php';
  if(params != null){
    URL = '/Admin/app/views/'+Archivo+'.php?Id='+params;
  }
  console.log('desde el router')
  var contenido = $.ajax ({
      url: URL,
      dataType: 'text',
      async: false,
  }).responseText;
  var contenedor = document.getElementById("contenedor");
  contenedor.innerHTML = contenido;
  var scripts = contenedor.getElementsByTagName("script");
  for (var i = 0; i < scripts.length; i++) {
      var scriptContent = scripts[i].innerHTML;
      var func = new Function(scriptContent);  // Crea una nueva función con el contenido del script
      func();  // Ejecuta la función
  }
  if(Archivo == 'Logout'){
    console.log('log')
    location.reload();
  }
  selectMenu(input)
  // console.log(contenedor)
  // console.log(contenido)
  // Definir el estado y la URL que deseas
  var state = { additionalInformation: 'Updated the URL with ReplaceState' };
  var title = Archivo;
  var url = '/Admin/'+Archivo;
  if(params != null){
    url = '/Admin/'+Archivo+'/'+params;
  }

  // Usar replaceState para cambiar la URL sin redirigir
  history.replaceState(state, title, url);
  $('#listado').DataTable({
    "paging": true,
    "searching": true,
    "ordering": true,
    "info": true,
    "lengthMenu": [5,10, 25, 50, 100],
    "columnDefs": [
      { "orderable": false, "targets": -1 },// Deshabilitar ordenamiento en la primera columna (Nombre)
      { "orderable": false, "targets": 0 } // Deshabilitar ordenamiento en la primera columna (Nombre)
    ],
    "language": {
      "decimal": "",
      "emptyTable": "No hay datos disponibles en la tabla",
      "info": "Mostrando _START_ a _END_ de _TOTAL_ entradas",
      "infoEmpty": "Mostrando 0 a 0 de 0 entradas",
      "infoFiltered": "(filtrado de _MAX_ entradas totales)",
      "infoPostFix": "",
      "thousands": ",",
      "lengthMenu": "Mostrar _MENU_ entradas",
      "loadingRecords": "Cargando...",
      "processing": "Procesando...",
      "search": "Buscar:",
      "zeroRecords": "No se encontraron registros coincidentes",
      "paginate": {
          "first": "Primero",
          "last": "Último",
          "next": "Siguiente",
          "previous": "Anterior"
      },
      "aria": {
          "sortAscending": ": activar para ordenar la columna ascendente",
          "sortDescending": ": activar para ordenar la columna descendente"
      }
  }
  });
  const width = window.innerWidth;
  if(width <= 1400){
    var menu = document.getElementById('nav-bar')
    var contenedor = document.getElementById('contenedor')
    menu.classList.remove('Menu');
    contenedor.classList.remove('Menu')
  }
}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////// FILES
var files = [];
function obtenerSrcMedia(base64) {
  // Eliminar cualquier prefijo que esté en la cadena (si existe)
  const cleanedBase64 = base64.replace(/^data:image\/(png|jpeg|gif|mp4|audio|application);base64,/, '');

  // Eliminar espacios y saltos de línea extra que podrían haber sido añadidos
  const base64Data = cleanedBase64.replace(/\s+/g, '');

  // Verificar que la cadena esté bien formada
  if (!/^[A-Za-z0-9+/=]+$/.test(base64Data)) {
    return 'Cadena base64 no válida';
  }

  // Decodificar base64 a binario
  const binaryString = atob(base64Data); // 'atob' convierte base64 a una cadena binaria
  const bytes = new Uint8Array(binaryString.length);

  // Convertir la cadena binaria en un array de bytes
  for (let i = 0; i < binaryString.length; i++) {
    bytes[i] = binaryString.charCodeAt(i);
  }

  // Obtener el "magic number" (los primeros 4 bytes)
  const magicNumber = bytes.slice(0, 4).map(byte => byte.toString(16).padStart(2, '0')).join('').toUpperCase();

  // Verificar el tipo de archivo según el "magic number" y retornar el src adecuado
  if (magicNumber.startsWith('89504E47')) { // PNG
    return '/image';
  } else if (magicNumber.startsWith('FFD8FF')) { // JPEG o JPG
    return '/image';
  } else if (magicNumber.startsWith('474946')) { // GIF
    return '/image';
  } else if (magicNumber.startsWith('000001')) { // MP4 video
    return '/video';
  } else if (magicNumber.startsWith('494433')) { // MP3 audio
    return '/audio';
  } else if (magicNumber.startsWith('504B03')) { // ZIP
    return '/application';
  } else {
    return 'Tipo no reconocido';
  }
}

function obtenerTipoArchivoPorExtension(extension) {
  // Definir las extensiones de archivos de imágenes y videos
  const imagenes = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tiff', 'webp'];
  const videos = ['mp4', 'mkv', 'avi', 'mov', 'wmv', 'flv', 'webm'];

  // Convertir la extensión a minúsculas para no importar si se pasa en mayúsculas o minúsculas
  const ext = extension.toLowerCase();

  // Verificar si la extensión pertenece a imágenes o videos
  if (imagenes.includes(ext)) {
    return 'imagen';
  } else if (videos.includes(ext)) {
    return 'video';
  } else {
    return 'Desconocido'; // Si la extensión no pertenece a imagen ni video
  }
}

function setFiles(files_array){
  console.log("Archivos Precargados: ", files_array);
  var contPreview = document.getElementById("cont-preview")

  files_array.forEach(file =>{
    console.log(file);
  // Crear un nuevo elemento div
  var newDiv = document.createElement('div');
  var newImg
  if (obtenerTipoArchivoPorExtension(file.Extension) == 'imagen') {
    // Si es una imagen
    console.log(1)
    newImg = document.createElement('img');
    newImg.src = `data:image/${file.Extension};base64,${file.File}`;
  } else if (obtenerTipoArchivoPorExtension(file.Extension) == 'video' || obtenerTipoArchivoPorExtension(file.Extension) == '/audio') {
    // Si es un video
    newImg = document.createElement('video');
    newImg.src = `data:video/${file.Extension};base64,${file.File}`;
    newImg.controls = true;
    console.log(2)
  }else{
    console.log(obtenerTipoArchivoPorExtension(file.Extension));
  }
  
  // Crear un nuevo elemento btn delete
  var btnDelete = document.createElement('button');
  btnDelete.textContent = 'x'
  btnDelete.onclick = ()=>{
    const divs = Array.from(document.getElementById("cont-preview").children);
    const index = divs.indexOf(newDiv)
    files.splice(index, 1);
    newDiv.remove();
    files.forEach(function(file, index) {
      file.Orden = index + 1
    })
  }
  btnDelete.classList.add("btnDelete");
  btnDelete.type = "button"

  // Crear un nuevo elemento btn NEXT
  var btnNext = document.createElement('button');
  btnNext.textContent = '>'
  btnNext.onclick = ()=>{
    const parent = document.getElementById("cont-preview")
    const children = parent.children
    const divs = Array.from(children);
    const index = divs.indexOf(newDiv)
    

    if (index >= 0 && index < files.length-1) {
      const element = files[index];
      files.splice(index, 1);  // Eliminamos el elemento
      files.splice(index + 1, 0, element);  // Insertamos el elemento una posición antes
      parent.insertBefore(children[index+1], children[index])

    }
    files.forEach(function(file, index) {
      file.Orden = index + 1
    })
  }
  btnNext.classList.add("btnNext");
  btnNext.type = "button"

  // Crear un nuevo elemento btn PREV
  var btnPrev = document.createElement('button');
  btnPrev.textContent = '<'
  btnPrev.onclick = ()=>{
    const parent = document.getElementById("cont-preview")
    const children = parent.children
    const divs = Array.from(children);
    const index = divs.indexOf(newDiv)
    if (index > 0 && index < files.length) {
      const element = files[index];
      files.splice(index, 1);  // Eliminamos el elemento
      files.splice(index - 1, 0, element);  // Insertamos el elemento una posición antes
      parent.insertBefore(children[index], children[index-1])

    }
    files.forEach(function(file, index) {
      file.Orden = index + 1
    })
  }
  btnPrev.classList.add("btnPrev");
  btnPrev.type = "button"


  newDiv.appendChild(btnPrev);
  newDiv.appendChild(newImg);
  newDiv.appendChild(btnDelete);
  newDiv.appendChild(btnNext);
  contPreview.appendChild(newDiv);
  })
   files = files_array
  FileChange();
}
// function EliminarFile(i){
//   var input = document.getElementById("inputImg")
//   input.files.file[0].delete()
// }
async function fileToBase64(file) {
  const reader = new FileReader();
  return new Promise((resolve, reject) => {
    reader.onloadend = () => {
      resolve(reader.result.split(',')[1]); // Devuelve solo la parte base64
    };
    reader.onerror = reject;
    reader.readAsDataURL(file);
  });
}
function FileChange(){
  const input = document.getElementById("inputImg")
  var contPreview = document.getElementById("cont-preview")
  
  Array.from(input.files).forEach( async function(file, index) {
    const base64 =  await fileToBase64(file);
    const fileExtension = file.name.split('.').pop().toLowerCase();
    files.push(
      {
        File: base64, 
        Orden: files.length+1,
        Extension: fileExtension,
      }
    );

    // Crear un nuevo elemento div
    var newDiv = document.createElement('div');
    var newImg
    console.log(file.type)
    if (file.type.startsWith("image/")) {
      // Si es una imagen
      newImg = document.createElement('img');
      newImg.src = URL.createObjectURL(file);
    } else if (file.type.startsWith("video/") || file.type.startsWith("audio/")) {
      // Si es un video
      newImg = document.createElement('video');
      newImg.src = URL.createObjectURL(file);
      newImg.controls = true;
    }
    
    // Crear un nuevo elemento btn delete
    var btnDelete = document.createElement('button');
    btnDelete.textContent = 'x'
    btnDelete.onclick = ()=>{
      const divs = Array.from(document.getElementById("cont-preview").children);
      const index = divs.indexOf(newDiv)
      files.splice(index, 1);
      newDiv.remove();
      files.forEach(function(file, index) {
        file.Orden = index + 1
      })
    }
    btnDelete.classList.add("btnDelete");
    btnDelete.type = "button"

    // Crear un nuevo elemento btn NEXT
    var btnNext = document.createElement('button');
    btnNext.textContent = '>'
    btnNext.onclick = ()=>{
      const parent = document.getElementById("cont-preview")
      const children = parent.children
      const divs = Array.from(children);
      const index = divs.indexOf(newDiv)
      

      if (index >= 0 && index < files.length-1) {
        const element = files[index];
        files.splice(index, 1);  // Eliminamos el elemento
        files.splice(index + 1, 0, element);  // Insertamos el elemento una posición antes
        parent.insertBefore(children[index+1], children[index])

      }
      files.forEach(function(file, index) {
        file.Orden = index + 1
      })
    }
    btnNext.classList.add("btnNext");
    btnNext.type = "button"

    // Crear un nuevo elemento btn PREV
    var btnPrev = document.createElement('button');
    btnPrev.textContent = '<'
    btnPrev.onclick = ()=>{
      const parent = document.getElementById("cont-preview")
      const children = parent.children
      const divs = Array.from(children);
      const index = divs.indexOf(newDiv)
      if (index > 0 && index < files.length) {
        const element = files[index];
        files.splice(index, 1);  // Eliminamos el elemento
        files.splice(index - 1, 0, element);  // Insertamos el elemento una posición antes
        parent.insertBefore(children[index], children[index-1])

      }
      files.forEach(function(file, index) {
        file.Orden = index + 1
      })
    }
    btnPrev.classList.add("btnPrev");
    btnPrev.type = "button"


    newDiv.appendChild(btnPrev);
    newDiv.appendChild(newImg);
    newDiv.appendChild(btnDelete);
    newDiv.appendChild(btnNext);
    contPreview.appendChild(newDiv);
  });

  files.forEach(function(file, index) {
    console.log(file)
    file.Orden = index + 1
  })
  console.log(files)

input.value = ''
console.log(input.value)
}




// function enviarForn(){
//   var form = document.getElementById("form");
  
//   console.log(form)
//   console.log(form.elements)
//   var datosFormulario = new FormData(form);
//   console.log(datosFormulario.entries())
// }
function enviarForm(entidad, metodo) {
const ApiUrl = `${API_URL}${entidad}/${metodo}`;

  const formulario = document.getElementById('form');
  
  // Crear un objeto FormData para manejar los archivos
  const datosFormulario = new FormData(formulario);
  
  // Crear un objeto JSON para los campos del formulario
  const datosJson = {};

  // Recorrer los datos del formulario
  datosFormulario.forEach((valor, nombre, parent) => {
    // Si el campo es de tipo 'file', solo añadimos el nombre del archivo (o los nombres si es múltiple)
    if (nombre == 'imagenes') {
      datosJson['archivos'] = files; // Guardamos los nombres de los archivos en un array
    }else if(nombre == 'categorias' || nombre == 'colores'){
      // datosJson[nombre] = 
      // console.log(datosJson[nombre])
      if (datosJson[nombre] != undefined){
        datosJson[nombre].push(valor)
      }else{
        datosJson[nombre] = [valor]

      }

    } else {
      // Para otros campos, simplemente los añadimos al objeto JSON
      datosJson[nombre] = valor;
      
    }
  });
  if (datosJson['categorias'] === undefined){
    datosJson['categorias'] = [];
  }
  if (datosJson['colores'] === undefined){
    datosJson['colores'] = [];
  }
  console.log('Datos a enviar:', datosJson);
  // const params = new URLSearchParams();
  // Object.keys(datosJson).forEach((key) => {
  //   if (Array.isArray(datosJson[key])) {
  //     // Manejar arrays
  //     // datosJson[key].forEach((item) => params.append(key, JSON.stringify(item)));
  //     params.append(key, JSON.stringify(datosJson[key])); // Aquí agrupamos todo el array en un solo parámetro
  //   } else {
  //     params.append(key, datosJson[key]);
  //   }
  // });
  // console.log(params.toString());
  
  fetch(ApiUrl, {
      method: 'POST', // Método HTTP
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      // body: JSON.stringify(datosJson), // Convierte el objeto en un string JSON
      body: JSON.stringify(datosJson) // Convierte el objeto en un string JSON
  })
      .then((respuesta) => {
          if (!respuesta.ok) {
              throw new Error('Error en la solicitud');
          }
          
          // console.log(respuesta); // Procesa la respuesta como JSON
          return respuesta.json();
      })
      .then(data => {
        // Aquí ya tienes los datos que vienen del servidor
        // console.log('Datos recibidos:', data);
        console.log(data);
        Swal.fire({
          title: '',
          text: 'Guardado con excito',
          icon: 'success',
          confirmButtonText: 'Aceptar'
        }).then((result) => {
          if (result.isConfirmed) {
             
          }
        })
      })
      .catch((error) => {
          console.error('Error:', error);
      });
}
async function login(){
    await enviarForm('login', 'admin')
   }
const EliminarRegistro = (controller, id)=>{
  Swal.fire({
        title: '',
        text: '¿Estas seguro de eliminar este registro?',
        icon: 'warning',
        confirmButtonText: 'Aceptar',
        showCancelButton: true,
        cancelButtonColor: "#d33",
        cancelButtonText: "cancelar",
      }).then((result) => {
        if (result.isConfirmed) {
          const params = new URLSearchParams({
            controller: controller,
            id: id,
          });
          fetch(url, {
              method: 'POST', // Método HTTP
              headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
              },
              // body: JSON.stringify(datosJson), // Convierte el objeto en un string JSON
              body: params.toString(), // Convierte el objeto en un string JSON
          })
              .then((respuesta) => {
                  if (!respuesta.ok) {
                      throw new Error('Error en la solicitud');
                  }
                  console.log(respuesta);
                  // console.log(respuesta); // Procesa la respuesta como JSON
                  return respuesta
              })
              .then(data => {
                // Aquí ya tienes los datos que vienen del servidor
                // console.log('Datos recibidos:', data);
                Swal.fire({
                  title: '',
                  text: 'Eliminado con excito',
                  icon: 'success',
                  confirmButtonText: 'Aceptar'
                }).then((result) => {
                  if (result.isConfirmed) {
                    console.log("recargar post eliminado")
                  }
                })
              })
              .catch((error) => {
                  console.error('Error:', error);
              });
        }
      })
}

const popUpMensaje = (nombre, mensaje) =>{
        Swal.fire({
          title: `Mensaje de ${nombre}`,
          text: mensaje,
          icon: 'info',
          confirmButtonText: 'Aceptar'
        })
    }
async function callApi(controller, method = "GET", data = null){
  const url = `${API_URL}${controller}`;
  return await fetch(url, {
      method: method, // Método HTTP
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      // body: JSON.stringify(datosJson), // Convierte el objeto en un string JSON
      body: JSON.stringify(data) // Convierte el objeto en un string JSON
  })
}
function formatInputDecimal(input) {
  // Eliminar cualquier carácter no numérico y no punto
  input.value = input.value.replace(/[^0-9.]/g, '');

  // Verificar si hay más de un punto
  if ((input.value.match(/\./g) || []).length > 1) {
    input.value = input.value.substring(0, input.value.length - 1);
  }

  // Limitar los decimales a dos dígitos
  if (input.value.includes('.')) {
    const [integerPart, decimalPart] = input.value.split('.');
    input.value = integerPart + '.' + (decimalPart.length > 2 ? decimalPart.substring(0, 2) : decimalPart);
  }
}




document.addEventListener('DOMContentLoaded', () => {
  var url = window.location.pathname;
  // Dividir la URL por '/'
  var parts = url.split('/');
  var desiredParts;
  var params;
  if(parts.length == 3){
    // Filtrar los segmentos que necesitas (en este caso, a partir del índice 2)
    desiredParts = parts.slice(2).join('/');  // Obtener '/Productos/Nuevo'
    params = null;             // Obtener el último segmento como '3'
  }
  if(parts.length == 4){
    // Filtrar los segmentos que necesitas (en este caso, a partir del índice 2)
    desiredParts = parts.slice(2).join('/');  // Obtener '/Productos/Nuevo'
    params = null;             // Obtener el último segmento como '3'
  }
  if(parts.length == 5){
    // Filtrar los segmentos que necesitas (en este caso, a partir del índice 2)
    desiredParts = parts.slice(2, -1).join('/');  // Obtener '/Productos/Nuevo'
    params = parts[parts.length - 1];       
  }
  console.log(desiredParts);
  if (desiredParts === ''){desiredParts = 'Inicio'}
  Router(desiredParts,null,params);

});
 function FileChange2(){
        files = [];
        document.getElementById('cont-preview').innerHTML = '';
        FileChange()
    }