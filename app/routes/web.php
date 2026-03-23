<?php
// PASO 5: hotel/app/routes/web.php (DEFINICIÓN DE RUTAS)

// RUTA LOGIN (SIN MIDDLEWARE, PARA MOSTRAR EL FORMULARIO DE LOGIN)
$router->get('/login', 'LoginController@index');
$router->post('/login', 'LoginController@auth');
// $router->post('/login', 'LoginController@Login');

// RUTA HOME (CON MIDDLEWARE DE AUTENTICACIÓN, PARA MOSTRAR HOME SOLO A USUARIOS AUTENTICADOS)
$router->get('/home', 'HomeController@index', 'LoginMiddleware');

// RUTA DE PRUEBA PARA MOSTRAR LAS HABITACIONES (CON MIDDLEWARE DE AUTENTICACIÓN)
$router->get('/rooms', 'RoomsController@index', 'LoginMiddleware');
$router->get('/rooms/reservas', 'RoomsController@reservas', 'LoginMiddleware'); // RUTA DE PRUEBA PARA MOSTRAR LAS HABITACIONES (CON MIDDLEWARE PERSONALIZADO)




// RUTA LOGOUT (CON MIDDLEWARE DE AUTENTICACIÓN, PARA CERRAR SESIÓN SOLO A USUARIOS AUTENTICADOS)
$router->get('/logout', 'LoginController@logout', 'LoginMiddleware');

