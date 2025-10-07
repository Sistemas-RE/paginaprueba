<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>ATECSA | Abastecedora Técnica de Servicios Ambientales</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="images/logo.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&family=Roboto:wght@300;500;700&display=swap" rel="stylesheet"> 

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
<!-- ===== ENCABEZADO ===== -->
<div class="container-fluid header-top">
  <div class="row align-items-center">
    <!-- LOGO -->
    <div class="col-lg-3 d-none d-lg-flex align-items-center justify-content-center header-bg">
      <a href="<?php echo e(route('inicio')); ?>" class="navbar-brand m-0 p-0">
        <img src="images/logo-atecsa.png" alt="ATECSA Logo" class="logo-img">
      </a>
    </div>

    <!-- INFORMACIÓN Y NAVBAR -->
    <div class="col-lg-8">
      <div class="row bg-white border-bottom d-none d-lg-flex py-2">
        <div class="col-lg-7 d-flex align-items-center justify-content-start">
          <div class="contact-item">
            <i class="fa fa-envelope text-primary me-2"></i>
            <small><a href="<?php echo e(route('contactanos')); ?>">Correos en Contactanos</a></small>
          </div>
          <div class="contact-item">
            <i class="fa fa-phone-alt text-primary me-2"></i>
            <small>55 5368 6301</small>
          </div>
        </div>

        <div class="col-lg-5 d-flex justify-content-end align-items-center">
          <div class="social-links">
            <a href="https://es-la.facebook.com/AATECSA/" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.instagram.com/atecsa_ambt/" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://www.tiktok.com/@atecsa_sa_de_cv" target="_blank"><i class="fab fa-tiktok"></i></a>
            <a href="https://www.linkedin.com/company/abastecedora-tecnica-de-servicios-ambientales-s-a-de-c-v" target="_blank"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>
      </div>

      <!-- NAVBAR -->
      <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <a href="<?php echo e(route('inicio')); ?>" class="navbar-brand d-block d-lg-none">
          <img src="images/logo-atecsa.png" alt="ATECSA Logo" class="logo-mobile">
        </a>

        <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="navbarCollapse">
          <div class="navbar-nav py-0">
            <a href="<?php echo e(route('inicio')); ?>" class="nav-item nav-link">Principal</a>
            <a href="<?php echo e(route('nosotros')); ?>" class="nav-item nav-link">Sobre Nosotros</a>
            <a href="<?php echo e(route('servicios')); ?>" class="nav-item nav-link">Servicios</a>
            <a href="<?php echo e(route('contactanos')); ?>" class="nav-item nav-link">Contáctanos</a>
            <a href="<?php echo e(route('proteccion')); ?>" class="nav-item nav-link proteccion-civil">Protección Civil</a>
            <a href="https://www.atecsalab.com" target="_blank" class="nav-item nav-link atecsalab">ATECSALAB</a>
          </div>
        </div>
      </nav>
    </div>
  </div>
</div>
<!-- ===== FIN ENCABEZADO ===== -->



   
<!-- Contenido -->
        <section>
            <?php echo $__env->yieldContent('contenido'); ?>
        </section>
      <!-- Fin del contenido --> 

      <section>
            <?php echo $__env->yieldContent('pie'); ?>
        
<!-- ===== PIE DE PÁGINA ===== -->
<footer class="footer text-white pt-5">
  <div class="container py-4">
    <div class="row">
      <!-- Logo e introducción -->
      <div class="col-lg-3 col-md-6 mb-4">
        <h1 class="footer-logo text-uppercase mb-3">ATECSA</h1>
        <p>Puedes seguirnos en nuestras redes sociales y conocer más sobre nosotros.</p>
        <div class="footer-social mt-3">
          <a href="https://es-la.facebook.com/AATECSA/" target="_blank"><i class="fab fa-facebook-f"></i></a>
          <a href="https://www.instagram.com/atecsa_ambt/" target="_blank"><i class="fab fa-instagram"></i></a>
          <a href="https://www.tiktok.com/@atecsa_sa_de_cv" target="_blank"><i class="fab fa-tiktok"></i></a>
          <a href="https://www.linkedin.com/company/abastecedora-tecnica-de-servicios-ambientales-s-a-de-c-v" target="_blank"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>

      <!-- Lo más visitado -->
      <div class="col-lg-3 col-md-6 mb-4">
        <h5 class="text-primary mb-3">Lo más Visitado</h5>
        <ul class="footer-links">
          <li><a href="<?php echo e(route('inicio')); ?>">Principal</a></li>
          <li><a href="<?php echo e(route('nosotros')); ?>">Sobre Nosotros</a></li>
          <li><a href="<?php echo e(route('servicios')); ?>">Servicios</a></li>
          <li><a href="<?php echo e(route('contactanos')); ?>">Contáctanos</a></li>
        </ul>
      </div>

      <!-- Links directos -->
      <div class="col-lg-3 col-md-6 mb-4">
        <h5 class="text-primary mb-3">Links Directos</h5>
        <ul class="footer-links">
          <li><a href="pdf/aviso-de-privacidad.pdf" target="_blank">Aviso de Privacidad</a></li>
          <li><a href="https://maps.app.goo.gl/QwP6cAkujMChLdedA" target="_blank">Mapa ATECSA</a></li>
          <li><a href="https://maps.app.goo.gl/VaGQuLUVxLLKXPqEA" target="_blank">Mapa ATECSALAB</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom text-center pt-4">
      <p class="mb-0">&copy; <span id="year"></span> ATECSA | Abastecedora Técnica de Servicios Ambientales</p>
    </div>
  </div>
</footer>

<!-- ===== FIN PIE DE PAGINA ===== -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary px-3 back-to-top"><i class="fa fa-angle-double-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

    <script src="js/script.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    

    </script>
</body>

</html><?php /**PATH C:\laragon\www\pagina\resources\views/plantilla1.blade.php ENDPATH**/ ?>