<?php
session_start();
require_once __DIR__ . '/../utils/json_helper.php';
require_once __DIR__ . '/../utils/torneio.php';

$participantes = ler_json(__DIR__ . '/../data/participantes.json');

if (!$participantes || $_SESSION['formato'] !== 'rotativas') {
    header('Location: configuracao.php');
    exit;
}

// Gerar 7 rodadas com duplas rotativas
$rodadas = gerar_rodadas_rotativas($participantes);

$data_dir = __DIR__ . '/../data';

// Salvar rodadas
if (!gravar_json($data_dir . '/rodadas.json', $rodadas)) {
    $_SESSION['erro'] = 'Erro ao gerar rodadas!';
    header('Location: configuracao.php');
    exit;
}

// Salvar metadados
$metadados = [
    'formato' => 'rotativas',
    'rodada_atual' => 1,
    'data_inicio' => date('Y-m-d H:i:s')
];
gravar_json($data_dir . '/metadados.json', $metadados);

header('Location: ../rodadas/rodadas.php');
exit;