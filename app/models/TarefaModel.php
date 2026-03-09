<?php

namespace App\Models;

use PDO;


class TarefaModel
{
    private $conexao;

    public function __construct($conexao)
    {
        $this->conexao = $conexao;
    }

    public function listar()
    {
        $stmt = $this->conexao->query("SELECT * FROM tarefas ORDER BY concluida ASC, criada_em DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function adicionar($descricao)
    {
        $stmt = $this->conexao->prepare("INSERT INTO tarefas (descricao) VALUES (?)");
        $stmt->execute([$descricao]);
    }
    public function concluir($id)
    {
        $stmt = $this->conexao->prepare("UPDATE tarefas SET concluida = !concluida WHERE id = ?");
        $stmt->execute([$id]);
    }
    public function deletar($id)
    {
        $stmt = $this->conexao->prepare("DELETE FROM tarefas WHERE id = ?");
        $stmt->execute([$id]);
    }
    public function atualizar($id, $descricao)
    {
        $stmt = $this->conexao->prepare("UPDATE tarefas SET descricao = ? WHERE id = ?");
        $stmt->execute([$descricao, $id]);
    }
}
