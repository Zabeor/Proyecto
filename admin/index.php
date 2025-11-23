<?php
require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Database.php';
Session::start();

$controller = $_GET['c'] ?? 'dashboard';
$action     = $_GET['a'] ?? 'index';

$map = [
  'auth' => 'AuthController',
  'dashboard' => 'DashboardController',
  'users' => 'UserController',
  'articles' => 'ArticleController',
  'gallery' => 'GalleryController',
];

$path = __DIR__ . "/controllers/{$map[$controller]}.php";
if (!isset($map[$controller]) || !file_exists($path)) { http_response_code(404); exit('Controlador no encontrado'); }
require_once $path;

$instance = new $map[$controller]();
if (!method_exists($instance, $action)) { http_response_code(404); exit('Acción no encontrada'); }
$instance->$action();
