<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/list/style.css">
</head>

<body>
    <h1>To-Do List</h1>

    <form action="index.php?action=adicionar" method="POST">
        <input type="text" name="descricao" placeholder="Nova tarefa...">
        <button type="submit">Adicionar</button>
    </form>
    <ul>
        <?php foreach ($tarefas as $tarefa): ?>
            <li <?php if ($tarefa['concluida']) echo 'class="concluida"'; ?>>
                <input type="checkbox"
                    <?php if ($tarefa['concluida']) echo 'checked'; ?>
                    onclick="window.location='index.php?action=concluir&id=<?php echo $tarefa['id']; ?>'">
                <?php echo $tarefa['descricao']; ?>
                <a href="index.php?action=deletar&id=<?php echo $tarefa['id']; ?>">✖</a>
            </li>
        <?php endforeach; ?>
    </ul>


</body>

</html>