

<?php $__env->startSection('contenido'); ?>
<div  id="contenedor">
    <header class="row row-45 px-3">
    <div class="col-sm-6 col-lg-5 wow fadeInLeft ">
        <h2 class="text-center">Sobre Nosotros</h2>
        <p class="text-justify ">En nuestro equipo, reunimos a un grupo de profesionales altamente experimentados y multidisciplinarios, 
            con más de 15 años de dedicación a proporcionar soluciones sólidas en áreas clave como el medio ambiente, 
            seguridad e higiene, salud ocupacional y gestión de riesgos. Fomentamos un ambiente basado en la confianza 
            y el respeto mutuo, y estamos firmemente comprometidos con la integridad y la excelencia profesional. 
            Nuestro compromiso inquebrantable se refleja en la búsqueda constante de la eficacia y la excelencia técnica 
            en cada uno de nuestros proyectos.</p>
</div>

<div  class="col-sm-6 col-lg-7 wow fadeInRight">
<h2 class="text-center">Aviso De Privacidad</h2>
<p  class="text-justify">El titular tiene derecho de acceder, rectificar y cancelar sus datos personales, así como de oponerse al tratamiento de 
    los mismos, solicitar plazos y requisitos, o revocar el consentimiento que para tal fin nos haya otorgado (derechos ARCO).
     Para ello es necesario presentar una petición por escrito al correo electrónico calidad@atecsamx.com o directamente en 
     Abastecedora Técnica de Servicios Ambientales, S.A. de C.V., con domicilio en calle 23 No. 166-1 Col. Prohogar C.P. 02600 
     Del. Azcapotzalco, México, Cd de México. Se informa que no se realizaran transferencia de datos personales, salvo aquellos
      que sean necesarios para atender requerimientos de información de una autoridad competente, que estén debidamente fundados
       y motivados.En caso de que exista un cambio de este aviso de privacidad, lo haremos de su conocimiento en la página web
        www.atecsamx.com</p>
</div>
    </header>
    <section>
        
        <p>Somos una empresa que comenzó hace  <span id="anio">2006</span> años . A lo largo de los años, hemos crecido y evolucionado para...</p>
    </section>
    <section>
        <h2>Nuestro Equipo</h2>
        <p>Conoce al equipo detrás de nuestro éxito...</p>
    </section>
    <section>
        <h2>Nuestra Misión</h2>
        <p>Nuestra misión es...</p>
    </section>
    <section>
        <h2>Nuestra Visión</h2>
        <p>Queremos ser líderes en...</p>
    </section>
</div>



<!-- Script JavaScript para calcular los años de funcionamiento -->
<script>
        // Función para calcular los años de funcionamiento
        function calcularAnios() {
            const anioElement = document.getElementById('anio');
            const anioInicio = 2006; // Año de inicio de la empresa
            const anioActual = new Date().getFullYear();
            const aniosDeFuncionamiento = anioActual - anioInicio;
            anioElement.textContent = aniosDeFuncionamiento;
        }

        // Llama a la función para calcular los años de funcionamiento
        calcularAnios();
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('plantilla1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pagina\resources\views/sobre-nosotros.blade.php ENDPATH**/ ?>