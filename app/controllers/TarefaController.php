<?php

namespace App\Controllers;

use App\Models\TarefaModel;


class TarefaController
{
    private $model;

    public function __construct($conexao)
    {
        $this->model = new TarefaModel($conexao);
    }

    public function listar()
    {
        $tarefas = $this->model->listar();
        require '../app/views/tarefas/index.php';
    }

    public function adicionar()
    {
        $descricao = $_POST['descricao'];

        if (empty($descricao)) {
            header("Location: index.php");
            exit;
        }
        $this->model->adicionar($descricao);
        header("Location: index.php");
        exit;
    }

    public function concluir()
    {
        $id = $_GET['id'];
        $this->model->concluir($id);
        header("Location: index.php");
        exit;
    }

    public function deletar()
    {
        $id = $_GET['id'];
        $this->model->deletar($id);
        header("Location: index.php");
        exit;
    }

    public function atualizar()
    {
          $descricao = $_POST['descricao'];
          $id = $_GET['id'];

        if (empty($descricao)) {
            header("Location: index.php");
            exit;
        }
        $this->model->atualizar($id, $descricao);
        header("Location: index.php");
        exit;

    }
}
