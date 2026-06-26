<?php
require_once __DIR__ . '/../utils/json_helper.php';
require_once __DIR__ . '/../utils/torneio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: rodadas.php');
    exit;
}

$participantes = ler_json(__DIR__ . '/../data/participantes.json');
$rodadas = ler_json(__DIR__ . '/../data/rodadas.json');
$metadados = ler_json(__DIR__ . '/../data/metadados.json');

if (!$participantes || !$rodadas || !$metadados) {
    header('Location: ../index.php');
    exit;
}

$rodada_atual = $metadados['rodada_atual'] ?? 1;
$num_partidas = isset($_POST['num_partidas']) ? (int)$_POST['num_partidas'] : 0;

// Atualizar placares da rodada atual
$rodada_idx = $rodada_atual - 1;
if (isset($rodadas[$rodada_idx])) {
    for ($i = 0; $i < $num_partidas; $i++) {
        $placar_a = isset($_POST["placar_a_$i"]) ? (int)$_POST["placar_a_$i"] : 0;
        $placar_b = isset($_POST["placar_b_$i"]) ? (int)$_POST["placar_b_$i"] : 0;
        
        if (isset($rodadas[$rodada_idx]['partidas'][$i])) {
            $rodadas[$rodada_idx]['partidas'][$i]['placar_a'] = $placar_a;
            $rodadas[$rodada_idx]['partidas'][$i]['placar_b'] = $placar_b;
            $rodadas[$rodada_idx]['partidas'][$i]['completa'] = true;
        }
    }
    $rodadas[$rodada_idx]['completa'] = true;
}

// Salvar rodadas atualizadas
gravar_json(__DIR__ . '/../data/rodadas.json', $rodadas);

// Calcular pontuação atualizada
$participantes = calcular_pontuacao($participantes, $rodadas);
gravar_json(__DIR__ . '/../data/participantes.json', $participantes);

// Avançar para próxima rodada
if ($rodada_atual < 7) {
    $metadados['rodada_atual'] = $rodada_atual + 1;
} else {
    $metadados['rodada_atual'] = 8; // Torneio finalizado
}

gravar_json(__DIR__ . '/../data/metadados.json', $metadados);

header('Location: rodadas.php');
exit;