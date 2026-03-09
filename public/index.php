<?php
require '../vendor/autoload.php';
require '../config/conexao.php';

use App\Controllers\TarefaController;
use Core\Router;

$controller = new TarefaController($conexao);
$action = $_GET['action'] ?? 'listar';

$router = new Router();
$router->handle($controller, $action);