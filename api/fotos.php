<?php
require_once __DIR__ . '/comum.php';
iniciarApi(['POST']);
$foto = $_FILES['foto'] ?? null;
if (!is_array($foto) || !isset($foto['error'], $foto['size'], $foto['tmp_name']) || !is_int($foto['error']) || $foto['error'] !== UPLOAD_ERR_OK || !is_int($foto['size']) || $foto['size'] <= 0 || $foto['size'] > 3 * 1024 * 1024 || !is_string($foto['tmp_name']) || !is_uploaded_file($foto['tmp_name'])) {
    responder(400, ['erro' => 'Envie uma imagem JPG, PNG ou WEBP de até 3 MB no campo foto.']);
}
$tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
try {
    $info = new finfo(FILEINFO_MIME_TYPE);
    $tipo = $info->file($foto['tmp_name']);
    $imagem = @getimagesize($foto['tmp_name']);
    if (!isset($tipos[$tipo]) || !$imagem || $imagem['mime'] !== $tipo || $imagem[0] < 1 || $imagem[1] < 1 || $imagem[0] > 12000 || $imagem[1] > 12000) {
        responder(400, ['erro' => 'O arquivo não é uma imagem JPG, PNG ou WEBP válida.']);
    }
    $diretorio = __DIR__ . '/../fotos';
    if (!is_dir($diretorio) && !mkdir($diretorio, 0755, true) && !is_dir($diretorio)) {
        responder(500, ['erro' => 'Não foi possível preparar a pasta de fotos.']);
    }
    $caminho = 'fotos/' . bin2hex(random_bytes(16)) . '.' . $tipos[$tipo];
    if (!move_uploaded_file($foto['tmp_name'], __DIR__ . '/../' . $caminho)) {
        responder(500, ['erro' => 'Não foi possível salvar a foto.']);
    }
    chmod(__DIR__ . '/../' . $caminho, 0644);
    responder(201, ['foto' => $caminho]);
} catch (Exception $erro) {
    error_log('Falha ao enviar foto: ' . $erro->getMessage());
    responder(500, ['erro' => 'Não foi possível salvar a foto.']);
}
