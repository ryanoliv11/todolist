<?php
require 'vendor/autoload.php';
require 'conexao.php';

use App\Controllers\TarefaController;

$controller = new TarefaController($conexao);
$action = $_GET['action'] ?? 'listar';
switch ($action) {
    case 'adicionar':
        $controller->adicionar();
        break;
    case 'concluir':
        $controller->concluir();
        break;
    case 'atualizar':
        $controller->atualizar();
        break;
    case 'deletar':
        $controller->deletar();
        break;

    default:
        $controller->listar();
        break;
}
