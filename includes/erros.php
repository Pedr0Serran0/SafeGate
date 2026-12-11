<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/funcoes.php';

ini_set('display_errors', '0');   // o utilizador nunca vê detalhes técnicos
error_reporting(E_ALL);

function registar_erro(string $mensagem): void
{
    $linha = '[' . date('Y-m-d H:i:s') . '] ' . $mensagem . PHP_EOL;
    error_log($linha, 3, LOG_FILE);
}

function pagina_erro(int $codigo, string $titulo, string $texto): void
{
    http_response_code($codigo);
    echo '<!DOCTYPE html><html lang="pt"><head><meta charset="utf-8">'
       . '<title>' . e($titulo) . '</title></head><body>'
       . '<h1>' . $codigo . ' ' . e($titulo) . '</h1>'
       . '<p>' . e($texto) . '</p>'
       . '<p><a href="' . BASE_URL . '/index.php">Voltar ao início</a></p>'
       . '</body></html>';
    exit;
}

// Avisos e notices do PHP passam a ser exceções
set_error_handler(function ($nivel, $msg, $ficheiro, $linha) {
    if (!(error_reporting() & $nivel)) {
        return false;
    }
    throw new ErrorException($msg, 0, $nivel, $ficheiro, $linha);
});

// Qualquer exceção não tratada: guarda no log e mostra mensagem genérica
set_exception_handler(function (Throwable $ex) {
    registar_erro(get_class($ex) . ': ' . $ex->getMessage()
        . ' em ' . $ex->getFile() . ':' . $ex->getLine());
    pagina_erro(500, 'Erro interno', 'Ocorreu um erro. Tente novamente mais tarde.');
});