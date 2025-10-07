

<?php $__env->startSection('contenido'); ?>
<!-- Titulo -->
<div class="container-fluid bg-page-header" style="margin-bottom: 90px;">
        <div class="container">
            <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
                <h3 class="display-3 text-white text-uppercase">Buzón de Quejas</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="<?php echo e(route('contactanos')); ?>">Contáctanos</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Buzón de Quejas</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Final del Titulo --> 
       
<!-- Texto introductorio -->
<div class="container my-4">
    <div class="row">
        <div class="col-12 text-center">
            <p class="lead">
                En <strong>ATECSA</strong>, tu opinión es lo más importante. Nos esforzamos constantemente por mejorar nuestros servicios y productos. Por eso, si tienes alguna queja o sugerencia, queremos escucharte. 
                <br><br>
                Al presentar esta queja, <strong>el Departamento de Calidad</strong> recibirá y evaluará cuidadosamente la información proporcionada. A partir de ahí,
                se iniciará un proceso de revisión en el que se involucrarán las áreas correspondientes para investigar la situación y encontrar una solución adecuada. Durante este proceso, 
                se mantendrá una comunicación continua para informar sobre el avance y asegurar que se tomen las medidas necesarias.
            </p>
        </div>
    </div>
</div>

 
<!-- Formulario Buzón de Quejas -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="text-center mb-4">Envíanos tu queja</h4>
                    <form action="https://formsubmit.co/calidad@atecsamx.com" method="POST">
                        <!-- Campo oculto para evitar spam -->
                        <input type="hidden" name="_captcha" value="false">
                        <!-- Redirección después del envío -->
                        <input type="hidden" name="_next" value="<?php echo e(route('quejas')); ?>">

                        <!-- Nombre completo -->
                        <div class="form-group">
                            <label for="name">Nombre completo</label>
                            <input type="text" id="name" name="Nombre" class="form-control" required placeholder="Tu nombre completo">
                        </div>

                        <!-- Correo electrónico -->
                        <div class="form-group">
                            <label for="email">Correo electrónico</label>
                            <input type="email" id="email" name="Correo" class="form-control" required placeholder="Tu correo electrónico">
                        </div>
                        
                        <!-- Categoría de la queja -->
                        <div class="form-group">
                            <label for="categoria">Categoría de la queja</label>
                            <select id="categoria" name="categoria" class="form-control">
                                <option value="Servicio al cliente">Servicio al cliente</option>
                                <option value="Informe">Informe</option>
                                <option value="Problemas con el Personal">Problemas con el Personal</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>

                        <!-- Fecha -->
                        <div class="form-group">
                            <label for="fecha">Fecha de la queja</label>
                            <input type="date" id="fecha" name="fecha" class="form-control" required>
                        </div>

                        <!-- Queja -->
                        <div class="form-group">
                            <label for="queja">Queja</label>
                            <textarea id="queja" name="queja" class="form-control" required placeholder="Escribe tu queja aquí..." rows="4"></textarea>
                        </div>


                        <!-- Botón de envío -->
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg">Enviar Queja</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Fin del formulario -->
  

<?php $__env->stopSection(); ?>

<?php $__env->startSection('pie'); ?>

<div class="container-fluid bg-secondary text-white pt-5 px-sm-3 px-md-5" style="margin-top: 90px;">
    <div class="row mt-5">
        <!-- Oficina -->
        <div class="col-lg-3 col-md-6 mb-4">
  <div class="d-flex justify-content-lg-center p-4" style="background: rgba(256, 256, 256, .05);">
    <i class="fa fa-2x fa-map-marker-alt text-primary"></i>
    <div class="ml-3">
      <!-- Primera oficina -->
      <h5 class="text-white">Nuestras Oficinas</h5>
      <p class="m-0 mb-2">
        <a href="https://maps.app.goo.gl/QwP6cAkujMChLdedA" target="_blank" class="text-white">
          Av. de los Maestros 495, Nueva Santa María, Azcapotzalco, 02800 Ciudad de México, CDMX
        </a>
      </p>

      <!-- Segunda oficina -->
      <h5 class="text-white mt-3">Oficinas ATECSALAB</h5>
      <p class="m-0">
        <a href="https://maps.app.goo.gl/VaGQuLUVxLLKXPqEA" target="_blank" class="text-white">
        Calle 23 No.166-1, Pro Hogar, Azcapotzalco, 02600 Ciudad de México, CDMX
        </a>
      </p>
    </div>
  </div>
</div>

        <!-- Correo -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="d-flex justify-content-lg-center p-4" style="background: rgba(256, 256, 256, .05);">
                <i class="fa fa-2x fa-envelope-open text-primary"></i>
                <div class="ml-3">
                    <h5 class="text-white">Correo Electrónico</h5>
                    <p class="m-0">ventas@atecsamx.com <br> cotizaciones@atecsamx.com</p>
                </div>
            </div>
        </div>
        <!-- Teléfono -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="d-flex justify-content-lg-center p-4" style="background: rgba(256, 256, 256, .05);">
                <i class="fa fa-2x fa-phone-alt text-primary"></i>
                <div class="ml-3">
                    <h5 class="text-white">Teléfono</h5>
                    <p class="m-0">56 1132 5496 <br> </p>
                </div>
            </div>
        </div>
        <!-- WhatsApp -->
        <div class="col-lg-3 col-md-6 mb-4">
    <div class="d-flex justify-content-lg-center p-4" style="background: rgba(256, 256, 256, .05);">
        <i class="fab fa-2x fa-whatsapp text-primary"></i>
        <div class="ml-3">
            <h5 class="text-white">WhatsApp</h5>
            <p class="m-0">
                <a href="https://wa.me/525620961688" target="_blank" class="text-white">56 2096 1688</a>
            </p>
        </div>
    </div>
</div>
</div>

<a href="<?php echo e(route('quejas')); ?>" class="buzon-container" title="Haz clic para dejar una queja">
  <div class="buzon-content">
    <span class="buzon-icon">📬</span>
    <span class="buzon-text">Buzón de Quejas</span>
  </div>
</a>

    
<?php $__env->stopSection(); ?>
<?php echo $__env->make('plantilla1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pagina\resources\views/quejas.blade.php ENDPATH**/ ?>