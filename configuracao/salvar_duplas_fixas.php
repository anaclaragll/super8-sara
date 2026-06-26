<?php
session_start();
require_once __DIR__ . '/../utils/json_helper.php';
require_once __DIR__ . '/../utils/torneio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $_SESSION['formato'] !== 'fixas') {
    header('Location: configuracao.php');
    exit;
}

$participantes = ler_json(__DIR__ . '/../data/participantes.json');

// Coletar as 4 duplas
$duplas = [];
for ($d = 1; $d <= 4; $d++) {
    $j1 = isset($_POST["jogador1_dupla$d"]) ? (int)$_POST["jogador1_dupla$d"] : 0;
    $j2 = isset($_POST["jogador2_dupla$d"]) ? (int)$_POST["jogador2_dupla$d"] : 0;
    
    if ($j1 <= 0 || $j2 <= 0 || $j1 === $j2) {
        $_SESSION['erro'] = "Dupla $d inválida!";
        header('Location: duplas_fixas.php');
        exit;
    }
    
    $duplas[] = ['id' => $d, 'jogador1' => $j1, 'jogador2' => $j2];
}

// Gerar rodadas para duplas fixas (todos contra todos com 4 duplas = 6 rodadas teóricas)
// Mas o desafio pede 7 rodadas, então vamos gerar rodadas aleatórias
$rodadas = gerar_rodadas_duplas_fixas($duplas);

// Salvar configuração e rodadas
$data_dir = __DIR__ . '/../data';

// Salvar duplas
if (!gravar_json($data_dir . '/duplas.json', $duplas)) {
    $_SESSION['erro'] = 'Erro ao salvar duplas!';
    header('Location: duplas_fixas.php');
    exit;
}

// Salvar rodadas
if (!gravar_json($data_dir . '/rodadas.json', $rodadas)) {
    $_SESSION['erro'] = 'Erro ao gerar rodadas!';
    header('Location: duplas_fixas.php');
    exit;
}

// Salvar metadados
$metadados = [
    'formato' => 'fixas',
    'rodada_atual' => 1,
    'data_inicio' => date('Y-m-d H:i:s')
];
gravar_json($data_dir . '/metadados.json', $metadados);

header('Location: ../rodadas/rodadas.php');
exit;