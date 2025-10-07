

<?php $__env->startSection('contenido'); ?>

 <!-- Carrusel mejorado -->
<div class="container-fluid p-0 mb-5 pb-5">
  <div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="7000" data-bs-pause="hover">
    
    <!-- Indicadores (dots) -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
    </div>

    <div class="carousel-inner">
      <div class="carousel-item position-relative active" style="height: 100vh; min-height: 400px;">
        <img src="images/img1.png" class="position-absolute w-100 h-100" style="object-fit: cover;" alt="Imagen 1">
        <div class="carousel-caption d-flex flex-column align-items-center justify-content-center px-3">
          <div class="text-block text-center">
            <h4 class="text-white text-uppercase mb-4" style="letter-spacing: 3px;">Abastecedora Técnica de Servicios Ambientales</h4>
            <h1 class="display-2 text-capitalize text-white mb-4">ATECSA</h1>
            <a href="<?php echo e(route('contactanos')); ?>" class="btn btn-primary btn-lg py-3 px-5">Contáctanos</a>
          </div>
        </div>
      </div>

      <div class="carousel-item position-relative" style="height: 100vh; min-height: 400px;">
        <img src="images/img1.png" class="position-absolute w-100 h-100" style="object-fit: cover;" alt="Imagen 2">
        <div class="carousel-caption d-flex flex-column align-items-center justify-content-center px-3">
          <div class="text-block text-center">
            <h4 class="text-white text-uppercase mb-4" style="letter-spacing: 3px;">Laboratorio acreditado ante la EMA y STPS</h4>
            <p class="text-white lead">Calidad, confianza e innovación ambiental</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Controles minimalistas -->
    <button class="carousel-control-prev custom-control" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
      <i class="fas fa-chevron-left"></i>
    </button>
    <button class="carousel-control-next custom-control" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
      <i class="fas fa-chevron-right"></i>
    </button>

  </div>
</div>



<?php $__env->stopSection(); ?>
<?php echo $__env->make('plantilla1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pagina\resources\views/inicio.blade.php ENDPATH**/ ?>