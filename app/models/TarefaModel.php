<?php

namespace App\Models;

class TarefaModel
{
    private $conexao;

    public function __construct($conexao)
    {
        $this->conexao = $conexao;
    }

    public function listar()
    {
        $resultado = mysqli_query($this->conexao, "SELECT * FROM tarefas");
        return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    }

    public function adicionar($descricao)
    {
        $stmt = mysqli_prepare($this->conexao, "INSERT INTO tarefas (descricao) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $descricao);
        mysqli_stmt_execute($stmt);
    }
    public function concluir($id)
    {
        $stmt = mysqli_prepare($this->conexao, "UPDATE tarefas SET concluida = !concluida WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    }
    public function deletar($id)
    {
        $stmt = mysqli_prepare($this->conexao, "DELETE FROM tarefas WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    }
    public function atualizar($id, $descricao)
    {
        $stmt = mysqli_prepare($this->conexao, "UPDATE tarefas SET descricao = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $descricao, $id);
        mysqli_stmt_execute($stmt);
    }
}
