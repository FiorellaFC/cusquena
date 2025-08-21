<?php
// app/routes/api.php
session_start();
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if($_SERVER['REQUEST_METHOD'] === 'OPTIONS'){ http_response_code(204); exit; }

require_once __DIR__.'/../config/config.php';
require_once __DIR__.'/../core/Database.php';
require_once __DIR__.'/../core/Helpers.php';

$config = require __DIR__.'/../config/config.php';
$db = new Database($config['db']);
$pdo = $db->pdo();

// -----------------
// Normalización de URI
// -----------------
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$scriptName = str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']));
$base = rtrim($scriptName, '/');

// Si el proyecto está en subcarpeta, recortamos ese "prefijo"
if ($base !== '' && $base !== '/' && strpos($uri, $base) === 0) {
    $uri = substr($uri, strlen($base));
}
$method = $_SERVER['REQUEST_METHOD'];

// -----------------
// Función de ayuda para rutas
// -----------------
function route($pattern){
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    return preg_match($pattern, $path);
}

// -----------------
// Controllers
// -----------------
require_once __DIR__.'/../controllers/AuthController.php';
require_once __DIR__.'/../controllers/ProductosController.php';
require_once __DIR__.'/../controllers/GastosController.php';
require_once __DIR__.'/../controllers/TrabajadoresController.php';
require_once __DIR__.'/../controllers/CotizacionesController.php';
require_once __DIR__.'/../controllers/PrestamosController.php';
require_once __DIR__.'/../controllers/RecaudosController.php';
require_once __DIR__.'/../controllers/BalancesController.php';

$auth = new AuthController($pdo);
$productos = new ProductosController($pdo);
$gastos = new GastosController($pdo);
$trab = new TrabajadoresController($pdo);
$cot = new CotizacionesController($pdo);
$prest = new PrestamosController($pdo);
$rec = new RecaudosController($pdo);
$bal = new BalancesController($pdo);

// -----------------
// Rutas
// -----------------

// Auth
if($uri==='/api/login' && $method==='POST')       $auth->login();
if($uri==='/api/logout' && $method==='POST')      $auth->logout();
if($uri==='/api/me' && $method==='GET')           $auth->me();

// Productos
if($uri==='/api/productos' && $method==='GET')    $productos->index();
if(preg_match('#^/api/productos/(\d+)$#',$uri,$m) && $method==='GET') $productos->show((int)$m[1]);
if($uri==='/api/productos' && $method==='POST')   $productos->create();
if(preg_match('#^/api/productos/(\d+)$#',$uri,$m) && $method==='PUT') $productos->update((int)$m[1]);
if(preg_match('#^/api/productos/(\d+)$#',$uri,$m) && $method==='DELETE') $productos->delete((int)$m[1]);
if($uri==='/api/compra' && $method==='POST')      $productos->compra();
if($uri==='/api/venta' && $method==='POST')       $productos->venta();

// Gastos
if($uri==='/api/gastos' && $method==='GET')       $gastos->list();
if($uri==='/api/gastos' && $method==='POST')      $gastos->create();

// Trabajadores & Cotizaciones
if($uri==='/api/trabajadores' && $method==='GET') $trab->list();
if($uri==='/api/trabajadores' && $method==='POST')$trab->create();
if(preg_match('#^/api/trabajadores/(\d+)$#',$uri,$m) && $method==='PUT') $trab->update((int)$m[1]);

if($uri==='/api/cotizaciones' && $method==='GET') $cot->listar();
if($uri==='/api/cotizaciones' && $method==='POST')$cot->marcar();

// Prestamos
if($uri==='/api/prestamos' && $method==='POST')   $prest->crear();
if($uri==='/api/prestamos/pagar' && $method==='POST') $prest->pagar();
if($uri==='/api/prestamos/plan' && $method==='GET')   $prest->plan();

// Recaudos
if($uri==='/api/recaudos' && $method==='GET')     $rec->listar();
if($uri==='/api/recaudos' && $method==='POST')    $rec->registrar();

// Balances
if($uri==='/api/balance/lubricentro' && $method==='GET') $bal->lubricentro();
if($uri==='/api/balance/general' && $method==='GET')     $bal->general();

// Si nada matchea
json_response(['error'=>'Ruta no encontrada: '.$uri], 404);
