<?php 

require_once __DIR__ . '/../includes/app.php';

use Controllers\LoginController;
use Controllers\ProyectoController;
use Controllers\tareaController;
use MVC\Router;
$router = new Router();

// login
$router->get ('/', [LoginController::class, 'login'] );
$router->post ('/', [LoginController::class, 'login'] );

// Logout
$router->get ('/logout', [LoginController::class, 'logout'] );

// crear
$router->get ('/crear', [LoginController::class, 'crear'] );
$router->post ('/crear', [LoginController::class, 'crear'] );

//formulario-olvide
$router->get('/olvide', [LoginController::class, 'olvide']);
$router->post('/olvide', [LoginController::class, 'olvide']);

// colocar el nuevo password.
$router->get('/restablecer', [LoginController::class, 'restablecer']);
$router->post('/restablecer', [LoginController::class, 'restablecer']);

// confirmacion de cuenta.
$router->get('/mensaje',[LoginController::class,'mensaje']);
$router->get('/confirmar',[LoginController::class,'confirmar']);


// ruta de proyectos
$router->get('/dashboard',[ProyectoController::class, 'index']);
$router->get('/crear-proyectos',[ProyectoController::class, 'crear']);
$router->post('/crear-proyectos',[ProyectoController::class, 'crear']);

$router->get('/proyecto',[ProyectoController::class, 'proyecto']);

// API para los proyectos.
$router->get('/api/tareas',[tareaController::class, 'index']);
$router->post('/api/tarea',[tareaController::class, 'crear']);
$router->post('/api/tarea/actualizar',[tareaController::class, 'actualizar']);
$router->post('/api/tarea/eliminar',[tareaController::class, 'eliminar']);

$router->get('/perfil',[ProyectoController::class, 'perfil']);
$router->post('/perfil',[ProyectoController::class, 'perfil']);

$router->get('/cambiar-password',[ProyectoController::class, 'cambiarPassword']);
$router->post('/cambiar-password',[ProyectoController::class, 'cambiarPassword']);


// Comprueba y valida las rutas, que existan y les asigna las funciones del Controlador
$router->comprobarRutas();      