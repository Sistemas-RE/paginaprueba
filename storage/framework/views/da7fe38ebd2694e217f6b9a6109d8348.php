

<?php $__env->startSection('contenido'); ?>
<!-- Titulo -->
<div class="container-fluid bg-page-header" style="margin-bottom: 90px;">
        <div class="container">
            <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
                <h3 class="display-3 text-white text-uppercase">Protección civil</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="<?php echo e(route('inicio')); ?>">página Principal</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Protección civil</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Final del Titulo --> 

<!-- Protección Civil Mejorada -->
<section class="py-5" id="proteccion-civil">
  <div class="container position-relative">
    <!-- Fondo visual (opcional) -->
    <div class="pc-background"></div>

    <!-- Encabezado -->
    <div class="text-center mb-5 position-relative" style="z-index:2;">
      <h2 class="fw-bold text-danger">
        <i class="fas fa-helmet-safety me-2"></i>
        Protección Civil
        <i class="fas fa-shield-alt ms-2"></i>
      </h2>
      <div class="mx-auto separator mb-3"></div>
      <p class="fw-bold text-danger fs-5 mb-3">
        Servicio a cargo de la gerente general: <strong>Ing. Lorena Sheila Hernández Hernández</strong>
      </p>
      <p class="text-muted fst-italic">
        Instrumento de planeación destinado a salvaguardar la integridad física de las personas y proteger instalaciones ante fenómenos perturbadores.
      </p>
    </div>

    <!-- Tabs de Ubicación -->
    <div class="row justify-content-center mb-4 position-relative" style="z-index:2;">
      <div class="col-md-6 d-flex justify-content-around">
        <button class="btn tab-btn active" data-target="cdmx"> 
          <i class="fas fa-city me-1"></i> Ciudad de México
        </button>
        <button class="btn tab-btn" data-target="edomex">
          <i class="fas fa-map-marked-alt me-1"></i> Estado de México
        </button>
      </div>
    </div>

    <!-- Contenido Tabs -->
    <div class="tab-content position-relative" style="z-index:2;">

      <!-- Ciudad de México -->
      <div class="tab-panel" id="cdmx">
        <div class="row g-4 justify-content-center">
          <div class="col-md-6 mb-4">
            <img src="images/pcate1.jpg" alt="Protección Civil CDMX" class="img-fluid rounded shadow">
          </div>
        </div>

        <div class="row g-4">
          <!-- Programas Especiales -->
          <div class="col-md-6 mb-4">
            <div class="card pc-card h-100">
              <i class="fas fa-file-alt fa-2x text-danger mb-3"></i>
              <h5 class="fw-bold text-danger mb-2">Programas Especiales</h5>
              <p>Elaboración de Programas Internos para establecimientos de Alto Riesgo y eventos masivos con aforo superior a 10,000 personas.</p>
              <p><strong>No. de registro:</strong> SGIRPC - HEHL 650206 - 200 / 25</p>
            </div>
          </div>

          <!-- Escuelas -->
          <div class="col-md-6 mb-4">
            <div class="card pc-card h-100">
              <i class="fas fa-school fa-2x text-danger mb-3"></i>
              <h5 class="fw-bold text-danger mb-2">Escuelas</h5>
              <p>Elaboración de Programas Internos de Protección Civil para escuelas.</p>
              <p><strong>No. de registro:</strong> SGIRPC - HEHL - 650206 / ESC - 012 / 25</p>
            </div>
          </div>

          <!-- Riesgo -->
          <div class="col-md-6 mb-4">
            <div class="card pc-card h-100">
              <i class="fas fa-exclamation-triangle fa-2x text-danger mb-3"></i>
              <h5 class="fw-bold text-danger mb-2">Riesgo</h5>
              <p>Elaboración de Estudios de Riesgo.</p>
              <p><strong>No. de registro:</strong> SGIRPC - HEHL 650206 - 017 / 24</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Estado de México -->
      <div class="tab-panel d-none" id="edomex">
        <div class="row g-4 justify-content-center">
          <div class="col-md-6 mb-4">
            <img src="images/pcate2.jpg" alt="Protección Civil EDOMEX" class="img-fluid rounded shadow">
          </div>
        </div>

        <div class="row g-4">
          <!-- Capacitación -->
          <div class="col-md-6 mb-4">
            <div class="card pc-card h-100">
              <i class="fas fa-users fa-2x text-danger mb-3"></i>
              <h5 class="fw-bold text-danger mb-2">Capacitación</h5>
              <p>Capacitación de brigadas de protección civil.</p>
            </div>
          </div>

          <!-- Programas Internos -->
          <div class="col-md-6 mb-4">
            <div class="card pc-card h-100">
              <i class="fas fa-file-contract fa-2x text-danger mb-3"></i>
              <h5 class="fw-bold text-danger mb-2">Programas Internos y Específicos</h5>
              <p>Elaboración de Programas Internos y Específicos.</p>
              <p><strong>No. de registro:</strong> 20500000000000L / 20500600000000L / 1209500 / 2025</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<?php $__env->stopSection(); ?>    
<?php echo $__env->make('plantilla1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pagina\resources\views/proteccion.blade.php ENDPATH**/ ?>