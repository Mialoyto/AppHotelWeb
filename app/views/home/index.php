<?php 
// require_once dirname(__DIR__) . '/config/config.php';
require_once APP_PATH . 'views/layouts/header.php';
?>
<!-- PANEL BOTON DE HAMBURGUESA -->

     <button id="btn-hamburger" class="p-3 text-2xl text-white focus:outline-none">
        ☰
     </button>

     <!-- PANEL LATERAL -->
    <div id="sidebar"
    class="fixed top-0 left-[-260px] w-64 h-full bg-gray-800 text-white transition-all duration-300">
    <h2 class="text-xl font-bold mb-6">Menú</h2>
    <a href="#" class="block py-2 hover:bg-slate-700 rounded">Inicio</a>
    <a href="#" class="block py-2 hover:bg-slate-700 rounded">Habitaciones</a>
    <a href="#" class="block py-2 hover:bg-slate-700 rounded">Servicios</a>
    <a href="#" class="block py-2 hover:bg-slate-700 rounded">Contacto</a>

    </div>




<h1 class="text-3xl font-bold text-center mt-8 text-white">Bienvenido al Hotel Premium <?= $_SESSION['user'] ?? '' ?></h1>
<a href="<?= BASE_URL ?>/logout" class="block text-center mt-4 text-blue-500 hover:underline">Cerrar Sesión</a>
<a href="<?= BASE_URL ?>/rooms" class="block text-center mt-4 text-blue-500 hover:underline">Habitaciones</a>

</body>

<?php
// CARGAMOS EL FOOTER
require_once APP_PATH . 'views/layouts/footer.php';
 ?>

 <script src="<?= BASE_URL . '/assets/js/home.js' ?>"></script>
 </html>