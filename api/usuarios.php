<?php
require_once __DIR__ . '/comum.php';
$metodo = iniciarApi(['GET', 'POST', 'PUT', 'DELETE']);
$id = lerId($metodo === 'PUT' || $metodo === 'DELETE');
require_once __DIR__ . '/../UsuarioDAO.php';

try {
    require __DIR__ . '/../conexao.php';
    $dao = new UsuarioDAO($conexao);
    if ($metodo === 'GET') {
        if ($id === null) {
            responder(200, $dao->listar());
        }
        $usuario = $dao->buscarPorId($id);
        responder($usuario ? 200 : 404, $usuario ?: ['erro' => 'Usuário não encontrado.']);
    }
    if ($metodo === 'PUT' || $metodo === 'DELETE') {
        if (!$dao->buscarPorId($id)) {
            responder(404, ['erro' => 'Usuário não encontrado.']);
        }
        if ($metodo === 'DELETE') {
            if ($dao->possuiVeiculos($id)) {
                responder(409, ['erro' => 'Exclua os veículos deste usuário antes de excluir o usuário.']);
            }
            $dao->excluir($id);
            responder(200, ['mensagem' => 'Usuário excluído.']);
        }
    }
    $dados = lerJson();
    $nome = $dados['nome'] ?? null;
    $email = $dados['email'] ?? null;
    if (!textoValido($nome, 100) || !textoValido($email, 100) || !filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
        responder(400, ['erro' => 'Informe um nome e um e-mail válido, com até 100 caracteres.']);
    }
    $nome = trim($nome);
    $email = trim($email);
    $existente = $dao->buscarPorEmail($email);
    if ($existente && (int) $existente['id_usuario'] !== $id) {
        responder(400, ['erro' => 'Este e-mail já está cadastrado.']);
    }
    if ($metodo === 'PUT') {
        $dao->atualizar($id, $nome, $email);
        responder(200, ['mensagem' => 'Usuário atualizado.', 'usuario' => $dao->buscarPorId($id)]);
    }
    $novoId = $dao->inserir($nome, $email);
    responder(201, ['mensagem' => 'Usuário cadastrado.', 'usuario' => $dao->buscarPorId($novoId)]);
} catch (PDOException $erro) {
    $codigo = $erro->errorInfo[1] ?? null;
    if ((int) $codigo === 1062) {
        responder(400, ['erro' => 'Este e-mail já está cadastrado.']);
    }
    if ((int) $codigo === 1451) {
        responder(409, ['erro' => 'Exclua os veículos deste usuário antes de excluir o usuário.']);
    }
    erroBanco($erro);
}

