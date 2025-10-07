

<?php $__env->startSection('contenido'); ?>

<!-- Titulo -->
<div class="container-fluid bg-page-header" style="margin-bottom: 90px;">
        <div class="container">
            <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
                <h3 class="display-3 text-white text-uppercase">Contáctanos</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="<?php echo e(route('inicio')); ?>">página Principal</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Contáctanos</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Final del Titulo -->   



<!-- Contactanos -->
<section class="container-fluid py-5 bg-light" id="contacto">
  <div class="container py-5">
    <div class="text-center pb-4">
      <h1 class="text-uppercase fw-bold">Contáctenos</h1>
      <h3 class="mb-4 text-muted">Cotizaciones e información</h3>
    </div>

    <div class="row g-4">

      <!-- Formulario -->
      <div class="col-lg-6">
        <div class="contact-form shadow-sm rounded p-4 bg-white">
          <form action="https://formsubmit.co/suscribete@atecsamx.com" method="POST">
            <div class="row g-3">
              <div class="col-sm-6">
                <input type="text" class="form-control form-control-lg" name="Nombre" placeholder="Tu Nombre" required>
              </div>
              <div class="col-sm-6">
                <input type="email" class="form-control form-control-lg" name="Correo" placeholder="Tu Correo" required>
              </div>
            </div>

            <div class="mt-3">
              <input type="text" class="form-control form-control-lg" name="Asunto" placeholder="Asunto" required>
            </div>

            <div class="mt-3">
              <textarea class="form-control form-control-lg" rows="6" name="Mensaje" placeholder="Mensaje" required></textarea>
            </div>

            <!-- Ocultar captcha automático y definir redirección -->
            <input type="hidden" name="_captcha" value="false">
            <input type="hidden" name="_next" value="<?php echo e(route('contactanos')); ?>">

            <div class="mt-4 text-center">
              <button type="submit" class="btn btn-primary btn-lg w-100 hover-btn">Enviar mensaje</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Mapa -->
      <div class="col-lg-6" style="min-height: 400px;">
        <div class="position-relative h-100 rounded shadow-sm overflow-hidden hover-scale">
          <iframe style="width: 100%; height: 100%; object-fit: cover;"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d940.4573388252707!2d-99.16518816716332!3d19.46292279124368!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1f8ecf50a227b%3A0x621ab066538dd1f!2sAv.%20de%20los%20Maestros%20495%2C%20Nueva%20Santa%20Mar%C3%ADa%2C%20Azcapotzalco%2C%2002800%20Ciudad%20de%20M%C3%A9xico%2C%20CDMX!5e0!3m2!1ses-419!2smx!4v1745961774491!5m2!1ses-419!2smx"
            frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0">
          </iframe>
        </div>
      </div>

    </div>
  </div>
</section>


    <!-- Final de Contactanos -->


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
    <i class="fa fa-2x fa-envelope-open text-primary me-3"></i>
    <div class="ml-3" style="flex: 1;"> <!-- Hace que el contenido tome más espacio -->
      <h5 class="text-white" style="font-size: 1.1rem;">Correo Electrónico</h5> <!-- un poco más grande -->
      <p class="m-0" style="font-size: 0.95rem; line-height: 1.3;">
        comercial@atecsamx.com <br>
        servicioacliente@atecsamx.com <br>
        ventas@atecsamx.com
      </p>
    </div>
  </div>
</div>

<!-- Teléfono -->
<div class="col-lg-3 col-md-6 mb-4">
  <div class="d-flex justify-content-lg-center p-3" style="background: rgba(256, 256, 256, .05);">
    <i class="fa fa-2x fa-phone-alt text-primary me-3"></i>
    <div class="ml-3" style="flex: 0.9;"> <!-- un poco más compacto -->
      <h5 class="text-white" style="font-size: 1rem;">Teléfono</h5>
      <p class="m-0" style="font-size: 0.9rem;">55 5368 6301</p>
    </div>
  </div>
</div>

<!-- WhatsApp -->
<div class="col-lg-3 col-md-6 mb-4">
  <div class="d-flex justify-content-lg-center p-3" style="background: rgba(256, 256, 256, .05);">
    <i class="fab fa-2x fa-whatsapp text-primary me-3"></i>
    <div class="ml-3" style="flex: 0.9;"> <!-- un poco más compacto -->
      <h5 class="text-white" style="font-size: 1rem;">WhatsApp</h5>
      <p class="m-0" style="font-size: 0.9rem;">
        <a href="https://wa.me/525620961688" target="_blank" class="text-white">56 2096 1688</a><br>
        <a href="https://wa.me/525611325496" target="_blank" class="text-white">56 1132 5496</a>
      </p>
    </div>
  </div>
</div>
</div>

<a href="<?php echo e(route('quejas')); ?>" class="buzon-container" title="Haz clic para dejar una queja">
  <span class="buzon-icon">📬</span>
  <span class="buzon-text">Buzón de Quejas</span>
</a>


    
<?php $__env->stopSection(); ?>
<?php echo $__env->make('plantilla1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pagina\resources\views/contactanos.blade.php ENDPATH**/ ?>