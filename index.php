<?php
session_start();
require_once 'Usuario.php';

$usuarios = Usuario::listarTodos();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuários</title>
</head>
<body>
    <h1>Lista de Usuários</h1>

    <?php if (empty($usuarios)): ?>
        <p><strong>Alerta:</strong> Não há registros cadastrados!</p>
        <p><a href="form.php">Clique aqui para incluir um novo nome</a></p>
    <?php else: ?>
        <ul>
            <?php foreach ($usuarios as $usuario): ?>
                <li><?= htmlspecialchars($usuario->getNome(), ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
        <p><a href="form.php">Cadastrar novo nome</a></p>
    <?php endif; ?>
</body>
</html>
