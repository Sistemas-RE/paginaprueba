

<?php $__env->startSection('contenido'); ?>

<!-- Titulo -->
<div class="container-fluid bg-page-header" style="margin-bottom: 90px;">
        <div class="container">
            <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
                <h3 class="display-3 text-white text-uppercase">Servicios</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="<?php echo e(route('inicio')); ?>">página Principal</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Servicios</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Final del Titulo -->   

<!-- Servicios -->
<section class="py-5 bg-light" id="services">
  <div class="container">
    <div class="row align-items-center">

      <!-- Imagen -->
      <div class="col-lg-6 mb-4 mb-lg-0">
        <img src="images/imagenate8.png" alt="Nuestros servicios" class="img-fluid rounded shadow">
      </div>

      <!-- Cards de servicios -->
      <div class="col-lg-6">
        <h2 class="mb-4 text-primary fw-bold">Nuestros Servicios</h2>
        <p class="text-muted mb-5">Ofrecemos soluciones profesionales en distintas áreas, siempre con el respaldo de las autoridades normalizadoras.</p>

        <div class="row g-4">

          <!-- Servicio 1: Ambiente Laboral -->
          <div class="col-sm-6">
            <a href="#ambiente-laboral" class="text-decoration-none">
              <div class="card h-100 shadow-sm border-0 text-center p-4 hover-scale">
                <i class="fas fa-briefcase fa-2x text-primary mb-3"></i>
                <h5 class="fw-bold mb-2">Ambiente Laboral</h5>
                <p class="text-muted small">Servicios especializados en el análisis y control de condiciones de trabajo para garantizar seguridad y bienestar.</p>
              </div>
            </a>
          </div>

          <!-- Servicio 2: Fuente Fija -->
          <div class="col-sm-6">
            <a href="#fuente-fija" class="text-decoration-none">
              <div class="card h-100 shadow-sm border-0 text-center p-4 hover-scale">
                <i class="fas fa-industry fa-2x text-primary mb-3"></i>
                <h5 class="fw-bold mb-2">Fuente Fija</h5>
                <p class="text-muted small">Control y monitoreo de emisiones de fuentes fijas conforme a normas ambientales vigentes.</p>
              </div>
            </a>
          </div>

          <!-- Servicio 3: Ruido -->
          <div class="col-sm-6">
            <a href="#ruido" class="text-decoration-none">
              <div class="card h-100 shadow-sm border-0 text-center p-4 hover-scale">
                <i class="fas fa-volume-up fa-2x text-primary mb-3"></i>
                <h5 class="fw-bold mb-2">Ruido</h5>
                <p class="text-muted small">Evaluación y medición de niveles de ruido en ambientes laborales e industriales.</p>
              </div>
            </a>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!-- Servicios -->

<!-- Nuestros Servicios -->
<section class="py-5 bg-light" id="servicios">
  <div class="container"> <!-- Encabezado --> 
    <div class="text-center mb-5"> <h2 class="fw-bold text-primary">Nuestros Servicios</h2>
    <p class="text-muted lead"> Creamos un ambiente de confianza y respeto mutuo, con un firme compromiso con la integridad y la excelencia profesional. Nuestro compromiso está con la eficacia y la calidad técnica. </p> </div>

<!-- Ambiente Laboral -->
<div class="mb-5" id="ambiente-laboral">
  <h3 class="text-center mb-4">
    <i class="fas fa-briefcase text-primary me-2"></i>Ambiente Laboral
  </h3>
  <div class="row g-4">
    <!-- NOM-011-STPS-2001 -->
    <div class="col-12 col-md-6 col-lg-3">
      <div class="card h-100 shadow-sm border-0 text-center p-4 hover-scale">
        <div class="mb-3">
          <i class="fas fa-volume-up fa-2x text-danger"></i>
        </div>
        <h5 class="fw-bold">NOM-011-STPS-2001</h5>
        <p class="text-muted small">
          Protege la salud auditiva de los trabajadores expuestos a niveles de ruido.
        </p>
      </div>
    </div>

    <!-- NOM-015-STPS-2001 -->
    <div class="col-12 col-md-6 col-lg-3">
      <div class="card h-100 shadow-sm border-0 text-center p-4 hover-scale">
        <div class="mb-3">
          <i class="fas fa-temperature-high fa-2x text-warning"></i>
        </div>
        <h5 class="fw-bold">NOM-015-STPS-2001</h5>
        <p class="text-muted small">
          Protege la salud de trabajadores expuestos a condiciones térmicas extremas.
        </p>
      </div>
    </div>

    <!-- NOM-022-STPS-2015 -->
    <div class="col-12 col-md-6 col-lg-3">
      <div class="card h-100 shadow-sm border-0 text-center p-4 hover-scale">
        <div class="mb-3">
          <i class="fas fa-bolt fa-2x text-info"></i>
        </div>
        <h5 class="fw-bold">NOM-022-STPS-2015</h5>
        <p class="text-muted small">
          Medidas de seguridad para evitar riesgos por electricidad estática.
        </p>
      </div>
    </div>

    <!-- NOM-025-STPS-2008 -->
    <div class="col-12 col-md-6 col-lg-3">
      <div class="card h-100 shadow-sm border-0 text-center p-4 hover-scale">
        <div class="mb-3">
          <i class="fas fa-lightbulb fa-2x text-success"></i>
        </div>
        <h5 class="fw-bold">NOM-025-STPS-2008</h5>
        <p class="text-muted small">
          Requerimientos de iluminación en áreas de los centros de trabajo.
        </p>
      </div>
    </div>
  </div>
</div>

<!-- Fuente Fija -->
<div class="mb-5" id="fuente-fija">
  <h3 class="text-center mb-4">
    <i class="fas fa-industry text-primary me-2"></i>
    Fuente Fija
    <i class="fas fa-industry text-primary ms-2"></i>
  </h3>

  <div class="row g-4 justify-content-center mx-0">
    <!-- Tarjeta 1 -->
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="card h-100 shadow-sm border-0 text-center p-3 hover-scale">
        <i class="fas fa-fire text-danger fa-2x mb-3"></i>
        <h5 class="fw-bold text-primary text-wrap">NADF-016-AMBT-2016</h5>
        <p class="text-muted small text-wrap">
          Control de emisiones de equipos industriales de combustión indirecta de 5 a 15 CC en la CDMX.
        </p>
      </div>
    </div>

    <!-- Tarjeta 2 -->
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="card h-100 shadow-sm border-0 text-center p-3 hover-scale">
        <i class="fas fa-wine-bottle text-success fa-2x mb-3"></i>
        <h5 class="fw-bold text-primary text-wrap">
          NOM-097-SEMARNAT-1995
          <span class="tooltip-trigger">
            <i class="fas fa-exclamation-circle text-danger ms-1"></i>
            <span class="tooltip-box">NOx no aprobados para giros federales.</span>
          </span>
        </h5>
        <p class="text-muted small text-wrap">
          Emisión de material particulado y óxidos de nitrógeno en procesos de fabricación de vidrio.
        </p>
      </div>
    </div>

    <!-- Tarjeta 3 -->
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="card h-100 shadow-sm border-0 text-center p-3 hover-scale">
        <i class="fas fa-cloud text-secondary fa-2x mb-3"></i>
        <h5 class="fw-bold text-primary text-wrap">NOM-043-SEMARNAT-1993</h5>
        <p class="text-muted small text-wrap">
          Emisión de partículas sólidas provenientes de fuentes fijas.
        </p>
      </div>
    </div>

    <!-- Tarjeta 4 -->
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="card h-100 shadow-sm border-0 text-center p-3 hover-scale">
        <i class="fas fa-burn text-warning fa-2x mb-3"></i>
        <h5 class="fw-bold text-primary text-wrap">
          NOM-085-SEMARNAT-2011
          <span class="tooltip-trigger">
            <i class="fas fa-exclamation-circle text-danger ms-1"></i>
            <span class="tooltip-box">NOx no aprobados para giros federales.</span>
          </span>
        </h5>
        <p class="text-muted small text-wrap">
          Emisión de equipos de combustión de calentamiento indirecto.
        </p>
      </div>
    </div>

    <!-- Tarjeta 5 -->
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="card h-100 shadow-sm border-0 text-center p-3 hover-scale">
        <i class="fas fa-smog text-info fa-2x mb-3"></i>
        <h5 class="fw-bold text-primary text-wrap">PM10 - Fuentes Fijas</h5>
        <p class="text-muted small text-wrap">
          Determinación de partículas inferiores a 10 micras.
        </p>
      </div>
    </div>
  </div>
</div>


 <!-- Ruido -->
<div class="mb-5" id="ruido">
  <h3 class="text-center mb-4">
    <i class="fas fa-volume-up text-primary me-2"></i>Ruido
  </h3>
  <div class="row g-4 justify-content-center">
    <!-- NADF-005-AMBT-2013 -->
    <div class="col-12 col-md-6 col-lg-6">
      <div class="card h-100 shadow-sm border-0 text-center p-4 hover-scale">
        <div class="mb-3">
          <i class="fas fa-bullhorn fa-2x text-danger"></i>
        </div>
        <h5 class="fw-bold">NADF-005-AMBT-2013</h5>
        <p class="text-muted small">
        Los límites máximos permisibles de niveles sonoros emitidos al ambiente por fuentes emisoras en la CDMX.
        </p>
      </div>
    </div>

    <!-- NOM-081-SEMARNAT-1994 -->
    <div class="col-12 col-md-6 col-lg-6">
      <div class="card h-100 shadow-sm border-0 text-center p-4 hover-scale">
        <div class="mb-3">
          <i class="fas fa-headphones fa-2x text-warning"></i>
        </div>
        <h5 class="fw-bold">NOM-081-SEMARNAT-1994</h5>
        <p class="text-muted small">
          Límites máximos permisibles de emisión de ruido y método de medición por fuentes fijas.
        </p>
      </div>
    </div>
  </div>
</div>

  </div>
</section>
<!-- Fin de Nuestros Servicios -->

<!-- CATALOGO -->
<section class="py-5 bg-light" id="acreditaciones-servicios">
  <div class="container">

    <!-- Acreditaciones y Aprobaciones -->
<div class="mb-5 text-center">
  <h2 class="fw-bold text-primary mb-4">Acreditaciones y Aprobaciones</h2>
  <div class="row row-cols-2 row-cols-sm-3 row-cols-md-6 g-4 justify-content-center">
    <!-- STPS -->
    <div class="col">
      <a href="https://www.gob.mx/stps" target="_blank" class="text-decoration-none">
        <div class="card h-100 border-0 shadow-sm p-3 hover-scale">
          <img src="images/stps-logo.webp" class="card-img-top img-fluid" alt="STPS">
          <div class="card-body p-2">
            <p class="text-center fw-bold text-primary mb-0">STPS</p>
          </div>
        </div>
      </a>
    </div>
    <!-- EMA -->
    <div class="col">
      <a href="https://www.ema.org.mx" target="_blank" class="text-decoration-none">
        <div class="card h-100 border-0 shadow-sm p-3 hover-scale">
          <img src="images/ema-logo.webp" class="card-img-top img-fluid" alt="EMA">
          <div class="card-body p-2">
            <p class="text-center fw-bold text-primary mb-0">EMA</p>
          </div>
        </div>
      </a>
    </div>
    <!-- PROFEPA -->
    <div class="col">
      <a href="https://www.gob.mx/profepa" target="_blank" class="text-decoration-none">
        <div class="card h-100 border-0 shadow-sm p-3 hover-scale">
          <img src="images/profepa-logo.webp" class="card-img-top img-fluid" alt="PROFEPA">
          <div class="card-body p-2">
            <p class="text-center fw-bold text-primary mb-0">PROFEPA</p>
          </div>
        </div>
      </a>
    </div>
    <!-- PADLA -->
    <div class="col">
      <a href="http://data.sedema.cdmx.gob.mx/padla/" target="_blank" class="text-decoration-none">
        <div class="card h-100 border-0 shadow-sm p-3 hover-scale">
          <img src="images/padla-logo.webp" class="card-img-top img-fluid" alt="PADLA">
          <div class="card-body p-2">
            <p class="text-center fw-bold text-primary mb-0">PADLA</p>
          </div>
        </div>
      </a>
    </div>
    <!-- SECTUR -->
    <div class="col">
      <a href="https://www.gob.mx/sectur" target="_blank" class="text-decoration-none">
        <div class="card h-100 border-0 shadow-sm p-3 hover-scale">
          <img src="images/sectur-logo.webp" class="card-img-top img-fluid" alt="SECTUR">
          <div class="card-body p-2">
            <p class="text-center fw-bold text-primary mb-0">SECTUR</p>
          </div>
        </div>
      </a>
    </div>
    <!-- SNCT -->
    <div class="col">
      <a href="http://snct.sectur.gob.mx/" target="_blank" class="text-decoration-none">
        <div class="card h-100 border-0 shadow-sm p-3 hover-scale">
          <img src="images/snct-logo.webp" class="card-img-top img-fluid" alt="SNCT">
          <div class="card-body p-2">
            <p class="text-center fw-bold text-primary mb-0">SNCT</p>
          </div>
        </div>
      </a>
    </div>
  </div>
  <p class="mt-4">
    Si deseas obtener más detalles sobre nuestras acreditaciones y aprobaciones, puedes hacer clic 
    <a class="btn btn-outline-danger btn-sm ms-2" href="pdf/acreditados-y-aprobados.pdf" target="_blank">AQUI</a>
  </p>
</div>

<!-- Servicios Adicionales y Catálogo -->
<div class="row g-4 justify-content-center">

  <!-- Catálogo -->
  <div class="col-12 col-md-6">
    <div class="card shadow-sm border-0 p-4 h-100 text-center">
      <i class="fas fa-book-open fa-2x text-primary mb-3"></i>
      <h2 class="fw-bold text-primary mb-3">Catálogo de ATECSA</h2>
      <p class="text-muted lead mb-4">
        Para conocer todos los productos y servicios que ATECSA tiene para ofrecer, puedes consultar nuestro catálogo completo. 
        Encontrarás detalles sobre nuestras soluciones, equipo especializado y las últimas innovaciones en el sector ambiental.
      </p>
      <a class="btn btn-danger btn-sm hover-btn" href="pdf/catalogo-atecsa.pdf" target="_blank">Catálogo Completo de ATECSA</a>
    </div>
  </div>

</div>

<!-- Fin de CATALOGO -->

<?php $__env->stopSection(); ?>
<?php echo $__env->make('plantilla1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pagina\resources\views/servicios.blade.php ENDPATH**/ ?>