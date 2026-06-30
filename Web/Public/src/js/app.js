const Menu = ()=>{
    const menu = document.getElementById("menu");
    menu.classList.toggle("active");
}
const EnviarMensaje = async()=>{
    const Nombre = document.getElementById('nombre').value;
    const Email = document.getElementById('email').value;
    const Mensaje = document.getElementById('mensaje').value;
    
    if(!isNullOrEmpity(Email) || !isNullOrEmpity(Mensaje) || !isNullOrEmpity(Nombre)){
        Alerta("Alerta", "Debe completar todos los campos!", "warning")
        return;
    }
   
    const data = {
        "Nombre": Nombre,
        "Email": Email,
        "Mensaje": Mensaje
    }
    const response = await fetchData('https://welderar.com/Api/mensaje/enviar', 'POST', data);
    if(response.Respuesta == "OK"){
        Alerta("Mensaje Enviado", "Nos pondremos en contacto a la brevedad!", "success");
    }
    console.log(response);
}
function isNullOrEmpity(cadena) {
  return cadena !== undefined && cadena !== null && cadena.trim() !== "";
}
const Alerta = (title, text, icon)=>{
    Swal.fire({
        title: title,
        text: text,
        icon: icon
        });
}

async function fetchData(url, method = "GET", data = null) {
  try {
    const options = {
      method,
      headers: {
        "Content-Type": "application/json",
      },
    };

    // Si es POST, agrega el cuerpo de la solicitud
    if (method === "POST" && data) {
      options.body = JSON.stringify(data);
    }

    const response = await fetch(url, options);

    // Maneja errores de respuesta
    if (!response.ok) {
      throw new Error(`Error ${response.status}: ${response.statusText}`);
    }

    // Devuelve el resultado en JSON
    return await response.json();
  } catch (error) {
    console.error("Error al hacer la solicitud:", error);
    throw error; // Propaga el error
  }
}


// grecaptcha.ready(function() {
//   grecaptcha.execute('your-site-key', { action: 'homepage' }).then(function(token) {
//     // Enviar este token al servidor para validación
//     document.getElementById('recaptcha-token').value = token;
//   });
// });

const getProductos = async ()=>{
  console.log("start");
  var productos = await fetchData(
    "https://welderar.com/Api/productos/obtener",
  )
  console.log("end");

  console.log(productos);
}
window.onload = ()=>{
  getProductos();

}