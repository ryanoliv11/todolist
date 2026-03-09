<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/list/public/style.css">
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
                <span><?php echo $tarefa['descricao']; ?></span>
                <button class="btn-editar" onclick="document.getElementById('editar-<?php echo $tarefa['id']; ?>').style.display='block'">editar</button> <a href="index.php?action=deletar&id=<?php echo $tarefa['id']; ?>">✖</a>

                <form id="editar-<?php echo $tarefa['id']; ?>" style="display:none" action="index.php?action=atualizar&id=<?php echo $tarefa['id']; ?>" method="POST">
                    <input type="text" name="descricao" value="<?php echo $tarefa['descricao']; ?>">
                    <button type="submit">Salvar</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>


</body>

</html>