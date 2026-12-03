<?php
require_once __DIR__ . '/comum.php';
$metodo = iniciarApi(['GET', 'POST', 'PUT', 'DELETE']);
$id = lerId($metodo === 'PUT' || $metodo === 'DELETE');
require_once __DIR__ . '/../VeiculoDAO.php';
require_once __DIR__ . '/../UsuarioDAO.php';

try {
    require __DIR__ . '/../conexao.php';
    $dao = new VeiculoDAO($conexao);
    $usuarios = new UsuarioDAO($conexao);
    if ($metodo === 'GET') {
        if ($id !== null) {
            $veiculo = $dao->buscarPorId($id);
            responder($veiculo ? 200 : 404, $veiculo ?: ['erro' => 'Veículo não encontrado.']);
        }
        $busca = $_GET['busca'] ?? '';
        $precoMaximo = $_GET['preco_maximo'] ?? '';
        $ordem = $_GET['ordem'] ?? 'recentes';
        if (!is_string($busca) || strlen($busca) > 100 || !is_string($ordem) || !in_array($ordem, ['recentes', 'menor', 'maior'], true)) {
            responder(400, ['erro' => 'Filtros de busca inválidos.']);
        }
        if ($precoMaximo !== '' && !precoValido($precoMaximo)) {
            responder(400, ['erro' => 'Preço máximo inválido.']);
        }
        responder(200, $dao->listar(trim($busca), $precoMaximo === '' ? null : $precoMaximo, $ordem));
    }
    $veiculo = null;
    if ($metodo === 'PUT' || $metodo === 'DELETE') {
        $veiculo = $dao->buscarPorId($id);
        if (!$veiculo) {
            responder(404, ['erro' => 'Veículo não encontrado.']);
        }
        if ($metodo === 'DELETE') {
            $dao->excluir($id);
            responder(200, ['mensagem' => 'Veículo excluído.']);
        }
    }
    $dados = lerJson();
    $idUsuario = inteiro($dados['id_usuario'] ?? null, 1, 2147483647);
    $marca = $dados['marca'] ?? null;
    $modelo = $dados['modelo'] ?? null;
    $ano = inteiro($dados['ano'] ?? null, 1900, (int) date('Y') + 1);
    $preco = $dados['preco'] ?? null;
    $km = inteiro($dados['quilometragem'] ?? ($veiculo['quilometragem'] ?? 0), 0, 2147483647);
    $foto = array_key_exists('foto', $dados) ? $dados['foto'] : ($veiculo['foto'] ?? null);
    if ($idUsuario === false || $ano === false || $km === false || !textoValido($marca, 50) || !textoValido($modelo, 50) || !precoValido($preco)) {
        responder(400, ['erro' => 'Informe vendedor, marca, modelo, ano, preço e quilometragem válidos.']);
    }
    if ($foto !== null && $foto !== '' && (!is_string($foto) || !preg_match('/^fotos\/[a-zA-Z0-9_-]{1,100}\.(jpg|jpeg|png|webp)$/D', $foto))) {
        responder(400, ['erro' => 'Foto inválida. Use o caminho local retornado pelo envio da foto.']);
    }
    if (!$usuarios->buscarPorId($idUsuario)) {
        responder(400, ['erro' => 'O usuário informado não existe.']);
    }
    $foto = $foto === '' ? null : $foto;
    if ($metodo === 'PUT') {
        $dao->atualizar($id, $idUsuario, trim($marca), trim($modelo), $ano, $preco, $km, $foto);
        responder(200, ['mensagem' => 'Veículo atualizado.', 'id_veiculo' => $id, 'veiculo' => $dao->buscarPorId($id)]);
    }
    $novoId = $dao->inserir($idUsuario, trim($marca), trim($modelo), $ano, $preco, $km, $foto);
    responder(201, ['mensagem' => 'Veículo cadastrado.', 'id_veiculo' => $novoId, 'veiculo' => $dao->buscarPorId($novoId)]);
} catch (PDOException $erro) {
    if ((int) ($erro->errorInfo[1] ?? 0) === 1452) {
        responder(400, ['erro' => 'O usuário informado não existe.']);
    }
    erroBanco($erro);
}

