

<?php $__env->startSection('contenido'); ?>

<!-- Titulo -->
<div class="container-fluid bg-page-header" style="margin-bottom: 90px;">
        <div class="container">
            <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
                <h3 class="display-3 text-white text-uppercase">Sobre Nosotros</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="<?php echo e(route('inicio')); ?>">página Principal</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Sobre Nosotros</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Final del Titulo -->    

<!-- Información sobre Nosotros Mejorada -->
<div class="sobre-nosotros-banner">
  <!-- Imagen de fondo -->
  <img src="images/imagenate6.jpeg" alt="Laboratorio" class="sobre-nosotros-img">

  <!-- Overlay -->
  <div class="sobre-nosotros-overlay"></div>

  <!-- Texto centrado -->
  <div class="sobre-nosotros-texto">
    <h1 class="text-white">¿Quiénes somos?</h1>
    <p>Somos un laboratorio de ensayo que opera en toda la República Mexicana bajo las directrices de la ISO/IEC 17025:2017, contamos con acreditaciones y aprobaciones clave que respaldan nuestra experiencia.</p>
    <ul>
      <li>Acreditación por la Entidad Mexicana de Acreditación, A.C.</li>
      <li>Aprobado ante la Secretaría del Trabajo y Previsión Social</li>
      <li>Aprobacion en el Padrón de Laboratorios Ambientales del Distrito Federal.</li>
      <li>Aprobacion en la Procuraduría Federal de Protección al Ambiente.</li>
      <li>Reconocimiento como Organismo Dictaminador del Sistema Nacional de Certificación Turística.</li>
      <li>Registro ante la Secretaría del Trabajo y Previsión Social como agente capacitador externo.</li>
    </ul>
  </div>
</div>

<!-- Fin Información sobre Nosotros -->


<!-- Misión y Visión Modernizada -->
<div class="container-fluid bg-secondary py-5 px-sm-3 px-md-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-white rounded shadow p-5">
                    <h2 class="text-center mb-5 text-dark fw-bold">Misión y Visión</h2>

                    <!-- Misión -->
                    <div class="mb-5 d-flex align-items-start gap-3 hover-scale">
                        <div class="icon-container bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-bullseye fa-lg"></i>
                        </div>
                        <div>
                            <h4 class="text-primary fw-bold">Misión</h4>
                            <p class="text-secondary mt-2">
                                Brindar servicios especializados a proveedores turísticos, industria y centros de trabajo, en medio ambiente, seguridad, salud ocupacional y aseguramiento de la calidad. Innovación, mejora continua y satisfacción del cliente son nuestro enfoque.
                            </p>
                        </div>
                    </div>

                    <!-- Visión -->
                    <div class="d-flex align-items-start gap-3 hover-scale">
                        <div class="icon-container bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-eye fa-lg"></i>
                        </div>
                        <div>
                            <h4 class="text-primary fw-bold">Visión</h4>
                            <p class="text-secondary mt-2">
                                Ser líderes nacionales, reconocidos por nuestra competencia técnica, calidad y confiabilidad en medio ambiente, turismo, seguridad y salud ocupacional, gestión integral de riesgos y aseguramiento de la calidad.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Fin Misión y Visión -->

<!-- Años de Experiencia -->
<div class="container-fluid position-relative py-5" style="background: url('images/imagenate1.jpg') center/cover no-repeat;">
  <div class="overlay" style="position:absolute; inset:0; background-color: rgba(0,0,0,0.5);"></div>
  <div class="container py-5 position-relative text-center text-white">
      <div class="mb-4 year-container">
          <div class="year-number" id="yearNumber">0</div>
          <div class="year-text">Años de Experiencia</div>
          <div class="year-description">
            <strong>ATECSA</strong>, fundada el <strong>22 de abril de 2005</strong>, brindando servicios que cumplen con <strong>Normas Ambientales</strong> y promueven el crecimiento de empresas.
          </div>
      </div>
  </div>
</div>
<!-- Fin Años de Experiencia -->


<!-- Sección: Valores -->
<div class="container-fluid bg-secondary py-5 px-sm-3 px-md-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="text-white">Nuestros Valores</h2>
        </div>
        <div class="row g-4">
            <!-- Valor -->
            <div class="col-md-6 col-lg-4">
                <div class="bg-white rounded shadow p-4 text-center h-100">
                    <div class="mb-3">
                        <i class="fas fa-star fa-2x text-primary"></i>
                    </div>
                    <h5>Excelencia</h5>
                </div>
            </div>
            <!-- Repetir para cada valor -->
            <div class="col-md-6 col-lg-4">
                <div class="bg-white rounded shadow p-4 text-center h-100">
                    <div class="mb-3">
                        <i class="fas fa-check-circle fa-2x text-primary"></i>
                    </div>
                    <h5>Responsabilidad</h5>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="bg-white rounded shadow p-4 text-center h-100">
                    <div class="mb-3">
                        <i class="fas fa-balance-scale fa-2x text-primary"></i>
                    </div>
                    <h5>Imparcialidad</h5>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="bg-white rounded shadow p-4 text-center h-100">
                    <div class="mb-3">
                        <i class="fas fa-user-secret fa-2x text-primary"></i>
                    </div>
                    <h5>Confidencialidad</h5>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="bg-white rounded shadow p-4 text-center h-100">
                    <div class="mb-3">
                        <i class="fas fa-handshake fa-2x text-primary"></i>
                    </div>
                    <h5>Compromiso</h5>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="bg-white rounded shadow p-4 text-center h-100">
                    <div class="mb-3">
                        <i class="fas fa-scale-balanced fa-2x text-primary"></i>
                    </div>
                    <h5>Ética</h5>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="bg-white rounded shadow p-4 text-center h-100">
                    <div class="mb-3">
                        <i class="fas fa-hand-peace fa-2x text-primary"></i>
                    </div>
                    <h5>Respeto</h5>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="bg-white rounded shadow p-4 text-center h-100">
                    <div class="mb-3">
                        <i class="fas fa-heart fa-2x text-primary"></i>
                    </div>
                    <h5>Honestidad</h5>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="bg-white rounded shadow p-4 text-center h-100">
                    <div class="mb-3">
                        <i class="fas fa-leaf fa-2x text-primary"></i>
                    </div>
                    <h5>Responsabilidad con el medio ambiente</h5>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Fin de Valores -->

<!-- Sección: Lo Que Nos Mueve -->
<div class="container-fluid lo-que-nos-mueve">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Lo Que Nos Mueve</h2>
        </div>

        <!-- Compromiso -->
        <div class="mb-5">
            <h4>Nuestro Compromiso</h4>
            <ul>
                <li><i class="fas fa-check"></i>Cuidado del medio ambiente</li>
                <li><i class="fas fa-check"></i>Bienestar de los trabajadores</li>
                <li><i class="fas fa-check"></i>Éxito y confianza de nuestros clientes</li>
            </ul>
        </div>

        <!-- Enfoque -->
        <div class="mb-5">
            <h4>Nuestro Enfoque</h4>
            <ul>
                <li><i class="fas fa-check"></i>Cumplimiento normativo</li>
                <li><i class="fas fa-check"></i>Mejora continua</li>
                <li><i class="fas fa-check"></i>Innovación tecnológica</li>
                <li><i class="fas fa-check"></i>Gestión basada en riesgos</li>
                <li><i class="fas fa-check"></i>Aseguramiento de la calidad</li>
            </ul>
        </div>

        <!-- Objetivo -->
        <div>
            <h4>Objetivo</h4>
            <p>
                Brindar soluciones que impulsan el crecimiento de las empresas a través del cumplimiento de Normas Oficiales Mexicanas, apoyando su responsabilidad social y competitividad.
            </p>
        </div>
    </div>
</div>
<!-- Fin Sección: Lo Que Nos Mueve -->

<!-- Aviso de Privacidad -->
<div class="container-fluid aviso-privacidad">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-white">
                    <h2 class="text-center mb-5">Aviso de Privacidad</h2>

                    <div class="d-flex align-items-start mb-4">
                        <div class="circle-number">1</div>
                        <div>
                            <h5>Tus Derechos y Tu Privacidad Importan</h5>
                            <p>
                                En <strong>ATECSA | Abastecedora Técnica de Servicios Ambientales</strong>, creemos en la importancia de proteger tus datos personales
                                y respetar tus derechos. Como titular de tus datos, cuentas con ciertos derechos que queremos que conozcas.
                            </p>
                        </div>
                    </div>

                    <p class="text-center mt-4">
                        Puedes consultar el aviso completo dando clic 
                        <a href="pdf/aviso-de-privacidad.pdf" target="_blank" class="fw-bold text-primary text-decoration-underline">aquí</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Fin Aviso de Privacidad -->

<?php $__env->stopSection(); ?>



<?php echo $__env->make('plantilla1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pagina\resources\views/nosotros.blade.php ENDPATH**/ ?>