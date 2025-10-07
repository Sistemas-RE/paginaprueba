<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu Empresa</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="/css/dark-mode.css" id="dark-mode-stylesheet">
</head>
<body>
    <header>
        <!-- Barra de navegación -->
        <nav>
            <div class="logo">
                <img src="/images/logo.ico" alt="Logo de tu empresa">
            </div>
            <ul>
                <li><a href="#">Inicio</a></li>
                <li><a href="#">Servicios</a></li>
                <li><a href="#">Acerca de nosotros</a></li>
                <li><a href="#">Contacto</a></li>
                <li>
                    <label class="switch">
                        <input type="checkbox" id="dark-mode-toggle">
                        <span class="slider round"></span>
                    </label>
                </li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>Bienvenido a Tu Empresa</h1>
            <p>Ofrecemos soluciones innovadoras para tu negocio</p>
            <a href="#" class="btn">Ver servicios</a>
        </div>
    </section>

    <!-- Sección de servicios -->
    <section class="services">
        <h2>Nuestros Servicios</h2>
        <div class="service">
            <img src="service1.png" alt="Servicio 1">
            <h3>Servicio 1</h3>
            <p>Descripción del servicio 1.</p>
        </div>
        <div class="service">
            <img src="service2.png" alt="Servicio 2">
            <h3>Servicio 2</h3>
            <p>Descripción del servicio 2.</p>
        </div>
        <div class="service">
            <img src="service3.png" alt="Servicio 3">
            <h3>Servicio 3</h3>
            <p>Descripción del servicio 3.</p>
        </div>
    </section>

    <!-- Sección de información -->
    <section class="about-us">
        <h2>Acerca de Nosotros</h2>
        <p>Somos una empresa comprometida con la excelencia y la innovación...</p>
        <a href="#" class="btn">Leer más</a>
    </section>

    <!-- Sección de contacto -->
    <section class="contact">
        <h2>Contacto</h2>
        <p>¿Tienes alguna pregunta? ¡Contáctanos!</p>
        <form>
            <input type="text" placeholder="Nombre">
            <input type="email" placeholder="Correo electrónico">
            <textarea placeholder="Mensaje"></textarea>
            <button type="submit" class="btn">Enviar</button>
        </form>
    </section>

    <!-- Pie de página -->
    <footer>
        <p>&copy; 2023 Tu Empresa. Todos los derechos reservados.</p>
    </footer>

    <!-- Script para cambiar el modo claro/oscuro -->
    <script src="/js/dark-mode-toggle.js"></script>

</body>
</html>
<?php /**PATH C:\laragon\www\primero\resources\views/inicio.blade.php ENDPATH**/ ?>