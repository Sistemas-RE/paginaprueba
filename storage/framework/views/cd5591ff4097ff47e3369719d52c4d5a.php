

<?php $__env->startSection('contenido'); ?>


<!-- Titulo -->
<div class="container-fluid bg-page-headers" style="margin-bottom: 90px;">
        <div class="container">
            <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
                <h3 class="display-3 text-white text-uppercase">ATECSALAB</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="<?php echo e(route('inicio')); ?>">página Principal</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Otras Empresas</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Final del Titulo -->  
<hr class="separador-degradado2">
<!-- Sección de Empresa Hermana -->
<section class="section bg-default text-center" id="empresa-hermana" style="background-color: #470227; color: #ffffff;">
  <div class="container">
    <h1 style="color: #FFFFFF;">ATECSALAB</h1><p><br></p>
    <p>Además de nuestros servicios, en ATECSA nos sentimos orgullosos de contar con una empresa hermana que ofrece una amplia gama de servicios adicionales para complementar nuestras soluciones.</p>
    <p class="mb-3">En <strong>ATECSALAB</strong> ponemos a disposición nuestros servicios como:</p>
    
    <ul class="list-unstyled mb-4">
      <li>• Unidad de Inspección</li>
      <li>• Agentes Capacitadores</li>
      <li>• Consultoría ambiental</li>
    </ul>

    <p class="mb-4">Integramos un equipo multidisciplinario de profesionales con una amplia experiencia, dedicados a brindar soluciones objetivas en materia ambiental, seguridad e higiene, salud ocupacional y administración de riesgos.</p>
    <p>Te invitamos a conocer más sobre su experiencia y lo que puede ofrecerte visitando su sitio web:</p>
    <a class="text-primary" href="https://www.atecsalab.com/" target="_blank">ATECSALAB: Unidad de Inspección y Consultoría Ambiental</a>
  </div>
</section>
<!-- Final de Empresa Hermana -->

<hr class="separador-degradado2">
    <?php $__env->stopSection(); ?>
<?php echo $__env->make('plantilla1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pagina\resources\views/atecsalab.blade.php ENDPATH**/ ?>