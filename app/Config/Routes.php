<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/login', 'LoginController::login');

$routes->post('/login', 'LoginController::loginGuarda');

$routes->get('/registro', 'LoginController::registro');

$routes->post('/registro', 'LoginController::guardarRegistro');

$routes->get('inicio', 'NoticiaController::mostrarTodas');

$routes->get('/crear_noticia', 'NoticiaController::crearNoticia');

$routes->post('/crear_noticia', 'NoticiaController::guardarNoticia');


$routes->get('/editar_noticia/(:num)', 'NoticiaController::editarNoticia/$1');

$routes->post('/editar_noticia', 'NoticiaController::updateNoticia');

$routes->post('inicio', 'NoticiaController::cambiarEstado');

$routes->get('/validar_noticia', 'NoticiaController::mostrarValidaciones');

$routes->post('/validar_noticia', 'NoticiaController::validarNoticia');

$routes->get('/historial_noticia/(:num)', 'HistorialController::mostrarHistorial/$1');
