<?php
header('Content-Type: text/plain; charset=utf-8');
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Execute este teste pelo terminal.');
}
ini_set('display_errors', '0');
require_once __DIR__ . '/UsuarioDAO.php';
require_once __DIR__ . '/VeiculoDAO.php';
$conexao = null;
try {
    require __DIR__ . '/conexao.php';
    $usuarios = new UsuarioDAO($conexao);
    $veiculos = new VeiculoDAO($conexao);
    $conexao->beginTransaction();
    $email = 'exemplo-' . bin2hex(random_bytes(8)) . '@exemplo.com';
    $idUsuario = $usuarios->inserir('Teste DAO', $email);
    $idVeiculo = $veiculos->inserir($idUsuario, 'Fiat', 'Uno', 2015, 25000, 90000, null);
    echo "CADASTRO E BUSCA:\n";
    print_r($usuarios->buscarPorId($idUsuario));
    print_r($veiculos->buscarPorId($idVeiculo));
    $usuarios->atualizar($idUsuario, 'Teste atualizado', $email);
    $veiculos->atualizar($idVeiculo, $idUsuario, 'Fiat', 'Palio', 2016, 27000, 80000, null);
    echo "ATUALIZAÇÃO:\n";
    print_r($usuarios->buscarPorId($idUsuario));
    print_r($veiculos->buscarPorId($idVeiculo));
    echo "LISTAGEM:\n";
    print_r($usuarios->listar());
    print_r($veiculos->listar('Fiat', 30000, 'menor'));
    $veiculos->excluir($idVeiculo);
    $usuarios->excluir($idUsuario);
    if ($veiculos->buscarPorId($idVeiculo) || $usuarios->buscarPorId($idUsuario)) {
        throw new Exception('Falha na exclusão.');
    }
    $conexao->rollBack();
    echo "Teste concluído com rollback. Nenhum registro de teste foi mantido.\n";
} catch (Exception $erro) {
    if ($conexao && $conexao->inTransaction()) {
        $conexao->rollBack();
    }
    error_log('Falha no exemplo DAO: ' . $erro->getMessage());
    http_response_code(500);
    echo "Não foi possível concluir o teste do banco de dados.\n";
    if (PHP_SAPI === 'cli') {
        exit(1);
    }
}

