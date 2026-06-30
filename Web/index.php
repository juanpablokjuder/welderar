<?php
require "app/app.php";

$preguntas = callApi("PreguntasFrecuentes/obtener");
$nosotros = callApi("Nosotros/obtener");
$web = callApi("Inicio/obtener");
$categorias = callApi("Productos/obtenerInicio");
$banners = callApi("Banner/obtener");

html("Werlderar | Inicio");
?>

<script src="https://www.google.com/recaptcha/api.js"></script>
<!-- <Baner de inicio> -->

<section class="banner" style="position: relative; ">
  <div class="swiper-container">
    <div class="swiper-wrapper">
      <!-- Slides -->
      <?php foreach ($banners['Data'] as $banner) { ?>
        <div class="swiper-slide">
          <img src="data:image/png;base64,<?php echo $banner['Imagen'] ?>" alt="Banner">
        </div>
      <?php } ?>

    </div>
    <!-- Paginación -->
  </div>
  <!-- <div class="swiper-pagination" style="position: absolute; bottom: 0;"></div> -->
</section>
<main>
  <div class="bg-dark">
    <div class="container pt-3 pb-2 ">
      <h1 class="text-center text-white"><?php echo $web['Data'][0]['Titulo'] ?></h1>
    </div>
  </div>
  <?php foreach ($categorias["Data"] as $categoria) { ?>
    <div class="container my-5">
      <div class="swiper swiper-prod2">
        <h2 class="text-center"><?php echo $categoria["Nombre"] ?></h2>
        <div class="swiper-wrapper">
          <?php foreach ($categoria['Productos'] as $producto) { ?>
            <a class="swiper-slide text-center" href="producto?id=<?php echo $producto['Id'] ?>">
              <div class="card">
                <img src="<?php echo $producto['Archivo'] ?>" class="card-img-top" alt="Producto 1">
                <div class="card-body">
                  <h5 class="card-title"><?php echo $producto['Nombre'] ?></h5>
                  <p class="text-end">$ <?= number_format($producto['Precio'], 2, ',', '.') ?></p>
                </div>
              </div>
            </a>
          <?php } ?>
        </div>
        <!-- Controles del carrusel -->
        <div class="swiper-pagination"></div>
      </div>
    </div>
  <?php } ?>
  <div class="container mt-2 mb-2 d-flex align-items-center justify-content-center">
    <a href="productos" class="btn btn-dark">Ver Todos</a>
  </div>
</main>
<!-- </Baner de inicio> -->
<section id="Nosotros">
  <svg class=" start-0 w-100" viewBox="0 -2 1440 320" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
    <path fill="#111"
      d="M0,160L48,149.3C96,139,192,117,288,122.7C384,128,480,160,576,176C672,192,768,192,864,170.7C960,149,1056,107,1152,101.3C1248,96,1344,128,1392,144L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
    </path>
  </svg>
  <div class="" style="background-color: #111; margin-top: -1px;">
    <div class="container">
      <h2 class="text-white text-center mb-5"><?php echo $nosotros['Data'][0]['Titulo'] ?></h2>
      <div class="row p-3">
        <div class="col-12 col-md-6 fs-4 lh-lg text-center" style="color: white">
          <?php echo $nosotros['Data'][0]['Descripcion'] ?>
          <!-- <p class="text-white fs-5 lh-lg">
            Nos apasiona convertir ideas en realidades tangibles, trabajando con materiales de alta calidad y con atención al detalle en cada proyecto. Ya sea que busques darle un toque industrial a tu hogar o mejorar tus espacios al aire libre con parrillas y fogoneros personalizados, nuestro compromiso es entregar soluciones que superen tus expectativas. ¡Transformemos juntos tus espacios en algo único!
            </p> -->
        </div>
        <div class="col-12 col-md-6">
          <img src="data:image/png;base64,<?php echo $nosotros['Data'][0]['Imagen'] ?>" class="w-100 rounded"
            alt="Producto 2">
        </div>
      </div>
    </div>

  </div>
  <div style="overflow: hidden;">
    <svg class="start-0 w-100" style="background-color: #fff;transform: rotatex(180deg);" viewBox="0 -2 1440 320"
      xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
      <path fill="#111"
        d="M0,160L48,149.3C96,139,192,117,288,122.7C384,128,480,160,576,176C672,192,768,192,864,170.7C960,149,1056,107,1152,101.3C1248,96,1344,128,1392,144L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
      </path>
    </svg>
  </div>

</section>
<section style="margin-top: -2px;" class="container py-5">
  <h2 class="text-center mb-5">Contáctanos</h2>
  <form action="https://welderar.com/Api/mensaje/enviar" class="container">
    <!-- Nombre -->
    <div class="mb-3">
      <label for="nombre" class="form-label">Nombre:</label>
      <input type="text" id="nombre" class="form-control" placeholder="Ingresa tu nombre" required>
    </div>

    <!-- Teléfono -->
    <div class="mb-3">
      <label for="telefono" class="form-label">Email:</label>
      <input type="email" id="email" class="form-control" placeholder="Ingresa tu email" required>
    </div>

    <!-- Mensaje -->
    <div class="mb-3">
      <label for="mensaje" class="form-label">Mensaje:</label>
      <textarea id="mensaje" class="form-control" rows="4" placeholder="Escribe tu mensaje aquí" required></textarea>
    </div>
    <div class="d-flex w-100 align-items-center justify-content-center">
      <!-- <div class="g-recaptcha" data-sitekey="6Le2I5oqAAAAAJTFb_FQpxz0PzMPmkVA8HdppFjZ"></div> -->
    </div>
    <!-- Botón Enviar -->
    <div class="text-center mt-2">
      <button type="button" class="btn btn-primary btn-lg" onclick="EnviarMensaje()">Enviar</button>
    </div>
  </form>
</section>
<section class="py-5">
  <div class="container">
    <h2 class="text-center mb-4">Preguntas Frecuentes</h2>
    <div class="accordion" id="faqAccordion">
      <?php foreach ($preguntas['Data'] as $pregunta) { ?>
        <div class="accordion-item rounded m-3">
          <h3 class="accordion-header" id="headingOne">
            <button class="accordion-button" type="button" data-bs-toggle="collapse"
              data-bs-target="#collapseOne<?php echo $pregunta["Id"] ?>" aria-expanded="false"
              aria-controls="collapseOne">
              <?php echo $pregunta["Pregunta"]; ?>
            </button>
          </h3>
          <div id="collapseOne<?php echo $pregunta["Id"] ?>" class="accordion-collapse collapse "
            aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              <?php echo $pregunta["Respuesta"]; ?>
            </div>
          </div>
        </div>
      <?php } ?>

    </div>
  </div>
</section>
<?php
footer();
?>


<!-- <script src="Public/src/js/app.js"></script> -->

<script>
  const swiper = new Swiper('.swiper-container', {
    loop: true, // Habilita el loop
    navigation: {
      nextEl: false,
      prevEl: false,
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
    autoplay: {
      delay: 3000, // Cambia de imagen cada 3 segundos
      disableOnInteraction: false,
    },
  });

  const swiper2 = new Swiper(".swiper-prod1", {
    loop: true, // Habilita el loop

    slidesPerView: 1,
    spaceBetween: 20,
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    breakpoints: {
      768: {
        slidesPerView: 2, // 2 productos en tablets
      },
      1024: {
        slidesPerView: 3, // 3 productos en desktops
      },
    },
  });
  const swiper3 = new Swiper(".swiper-prod2", {
    loop: true, // Habilita el loop

    slidesPerView: 2,
    spaceBetween: 20,
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    breakpoints: {
      768: {
        slidesPerView: 2, // 2 productos en tablets
      },
      1024: {
        slidesPerView: 3, // 3 productos en desktops
      },
    },
  });
</script>