<?php
class UsuarioDAO
{
    private $conexao;

    function __construct($conexao)
    {
        $this->conexao = $conexao;
    }

    function listar()
    {
        $comando = $this->conexao->prepare('SELECT id_usuario, nome, email FROM usuarios ORDER BY id_usuario');
        $comando->execute();
        return $comando->fetchAll();
    }

    function buscarPorId($id)
    {
        $comando = $this->conexao->prepare('SELECT id_usuario, nome, email FROM usuarios WHERE id_usuario = ?');
        $comando->execute([$id]);
        return $comando->fetch();
    }

    function buscarPorEmail($email)
    {
        $comando = $this->conexao->prepare('SELECT id_usuario, nome, email FROM usuarios WHERE email = ?');
        $comando->execute([$email]);
        return $comando->fetch();
    }

    function possuiVeiculos($id)
    {
        $comando = $this->conexao->prepare('SELECT COUNT(*) FROM veiculos WHERE id_usuario = ?');
        $comando->execute([$id]);
        return $comando->fetchColumn() > 0;
    }

    function inserir($nome, $email)
    {
        $comando = $this->conexao->prepare('INSERT INTO usuarios (nome, email) VALUES (?, ?)');
        $comando->execute([$nome, $email]);
        return (int) $this->conexao->lastInsertId();
    }

    function atualizar($id, $nome, $email)
    {
        $comando = $this->conexao->prepare('UPDATE usuarios SET nome = ?, email = ? WHERE id_usuario = ?');
        $comando->execute([$nome, $email, $id]);
        return $comando->rowCount();
    }

    function excluir($id)
    {
        $comando = $this->conexao->prepare('DELETE FROM usuarios WHERE id_usuario = ?');
        $comando->execute([$id]);
        return $comando->rowCount();
    }
}

