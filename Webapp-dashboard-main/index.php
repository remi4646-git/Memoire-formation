 <?php

 // Report all PHP errors
error_reporting(-1);
session_start();

require_once './utils/functions.php';
require_once './config.php';
// On charge les définitions de classes UNE SEULE FOIS ici
require_once './controller/Dashboardcontroller.php';
require_once './controller/EmployeController.php';
require_once './controller/PrimeController.php';

$url = parse_url($_SERVER['REQUEST_URI']);
$pathRaw = $url['path'] ?? '/';
$path = strtolower(rtrim($pathRaw, '/'));
if ($path === '') $path = '/';

// Debug: log request URI and resolved path (temporarily)
$debug = sprintf("[%s] REQUEST_URI=%s | pathRaw=%s | path=%s | script=%s\n",
    date('Y-m-d H:i:s'),
    $_SERVER['REQUEST_URI'] ?? '-',
    $pathRaw,
    $path,
    __FILE__
);
@file_put_contents(__DIR__ . '/logs/request_debug.log', $debug, FILE_APPEND);

switch($path){
    case '/' :
    case '/webapp-dashboard-main' :
    case '/webapp-dashboard-main/dashboard' :
    case '/webapp-board' :
    case '/webapp-board/dashboard' :
        $ctrl = new DashboardController($pdo);
        $ctrl->displayDashboard();
        break;

    case '/webapp-dashboard-main/employes' :
    case '/webapp-board/employes' :
        $ctrl = new EmployeController($pdo);
        $ctrl->displayEmployes();
        break;

    case '/webapp-dashboard-main/primes' :
    case '/webapp-board/primes' :
        $ctrl = new PrimeController($pdo);
        $ctrl->displayPrimes();
        break;

    default :
        http_response_code(404);
        echo "<h1>Erreur 404 : Page introuvable</h1>";
        break;
}