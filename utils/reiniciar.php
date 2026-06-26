<?php
session_start();

$data_dir = __DIR__ . '/../data';

// Arquivos a deletar
$arquivos = [
    $data_dir . '/participantes.json',
    $data_dir . '/rodadas.json',
    $data_dir . '/duplas.json',
    $data_dir . '/metadados.json'
];

foreach ($arquivos as $arquivo) {
    if (file_exists($arquivo)) {
        unlink($arquivo);
    }
}

// Limpar sessão
session_destroy();

// Redirecionar para início
header('Location: ../index.php');
exit;