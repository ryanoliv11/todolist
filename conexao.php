<?php
$host = "localhost";
$usuario = "root";
$senha = "";     
$banco = "todo_db";

$conexao = mysqli_connect($host, $usuario, $senha, $banco);

if (!$conexao) {
    die("Erro na conexão: " . mysqli_connect_error());
}
?>