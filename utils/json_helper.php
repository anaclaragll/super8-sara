<?php

/**
 * Lê um arquivo JSON e retorna como array
 */
function ler_json($arquivo) {
    if (!file_exists($arquivo)) {
        return null;
    }
    
    $conteudo = file_get_contents($arquivo);
    if ($conteudo === false) {
        return null;
    }
    
    return json_decode($conteudo, true);
}

/**
 * Grava um array como JSON em arquivo
 */
function gravar_json($arquivo, $dados) {
    $json = json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
    if ($json === false) {
        return false;
    }
    
    // Criar diretório se não existir
    $dir = dirname($arquivo);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    
    return file_put_contents($arquivo, $json) !== false;
}