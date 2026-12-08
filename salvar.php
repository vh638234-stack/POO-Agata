<?php
require_once 'Usuario.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome'])) {
    Usuario::cadastrar($_POST['nome']);
}

header('Location: index.php');
exit;
?>
