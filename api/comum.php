<?php
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
ini_set('display_errors', '0');

function responder($codigo, $dados)
{
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function iniciarApi($permitidos)
{
    $token = getenv('API_TOKEN') ?: 'bruno-jean-aula';
    $autorizacao = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if ($autorizacao === '' && function_exists('getallheaders')) {
        foreach (getallheaders() as $nome => $valor) {
            if (strcasecmp($nome, 'Authorization') === 0) {
                $autorizacao = $valor;
            }
        }
    }
    if (!is_string($autorizacao) || !preg_match('/^Bearer (\S+)$/i', $autorizacao, $partes) || !hash_equals($token, $partes[1])) {
        header('WWW-Authenticate: Bearer');
        responder(401, ['erro' => 'Token ausente ou inválido.']);
    }
    $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!in_array($metodo, $permitidos, true)) {
        header('Allow: ' . implode(', ', $permitidos));
        responder(405, ['erro' => 'Método não permitido.']);
    }
    return $metodo;
}

function inteiro($valor, $minimo, $maximo)
{
    if (!is_int($valor) && !is_string($valor)) {
        return false;
    }
    return filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => $minimo, 'max_range' => $maximo]]);
}

function lerId($obrigatorio)
{
    if (!array_key_exists('id', $_GET)) {
        if ($obrigatorio) {
            responder(400, ['erro' => 'Informe o ID.']);
        }
        return null;
    }
    $id = inteiro($_GET['id'], 1, 2147483647);
    if ($id === false) {
        responder(400, ['erro' => 'ID inválido.']);
    }
    return $id;
}

function lerJson()
{
    $corpo = file_get_contents('php://input', false, null, 0, 16385);
    if (strlen($corpo) > 16384) {
        responder(400, ['erro' => 'JSON muito grande.']);
    }
    $objeto = json_decode($corpo);
    if (json_last_error() !== JSON_ERROR_NONE || !is_object($objeto)) {
        responder(400, ['erro' => 'Envie um objeto JSON válido.']);
    }
    return (array) $objeto;
}

function textoValido($valor, $limite)
{
    return is_string($valor) && trim($valor) !== '' && strlen($valor) <= $limite;
}

function precoValido($valor)
{
    return (is_string($valor) || is_int($valor) || is_float($valor))
        && preg_match('/^\d+(\.\d{1,2})?$/D', (string) $valor)
        && is_finite((float) $valor) && $valor > 0 && $valor <= 99999999.99;
}

function erroBanco($erro)
{
    error_log('Falha no banco de dados: ' . $erro->getMessage());
    responder(500, ['erro' => 'Não foi possível acessar o banco de dados.']);
}
