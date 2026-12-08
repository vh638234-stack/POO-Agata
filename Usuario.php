<?php

class Usuario {
    private $nome;

    public function __construct($nome = null) {
        if ($nome !== null) {
            $this->setNome($nome);
        }
    }

    // Método GET: retorna o valor do atributo privado $nome
    public function getNome() {
        return $this->nome;
    }

    // Método SET: sanitiza e valida antes de atribuir
    public function setNome($nome) {
        $nomeLimpo = trim((string) $nome);
        if (!empty($nomeLimpo)) {
            $this->nome = $nomeLimpo;
        }
    }

    // Método estático: lista todos os usuários salvos na sessão
    public static function listarTodos() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuarios']) || !is_array($_SESSION['usuarios'])) {
            $_SESSION['usuarios'] = [];
        }

        $listaUsuarios = [];
        foreach ($_SESSION['usuarios'] as $dados) {
            $usuarioObj = new Usuario();
            $usuarioObj->setNome($dados['nome'] ?? '');
            if ($usuarioObj->getNome() !== null) {
                $listaUsuarios[] = $usuarioObj;
            }
        }

        return $listaUsuarios;
    }

    // Método estático: valida com SET/GET e salva um novo usuário na sessão
    public static function cadastrar($nome) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuarios']) || !is_array($_SESSION['usuarios'])) {
            $_SESSION['usuarios'] = [];
        }

        $novoUsuario = new Usuario($nome);

        if ($novoUsuario->getNome() !== null) {
            $_SESSION['usuarios'][] = ['nome' => $novoUsuario->getNome()];
        }
    }
}
?>
