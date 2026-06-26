<?php
require_once __DIR__ . '/../utils/json_helper.php';

// Validar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro.php');
    exit;
}

// Coletar dados dos 8 participantes
$participantes = [];
$erro = false;

for ($i = 1; $i <= 8; $i++) {
    $nome = isset($_POST["nome_$i"]) ? trim($_POST["nome_$i"]) : '';
    $apelido = isset($_POST["apelido_$i"]) ? trim($_POST["apelido_$i"]) : '';
    
    // Validação
    if (empty($nome)) {
        $erro = true;
        break;
    }
    
    $participantes[] = [
        'id' => $i,
        'nome' => $nome,
        'apelido' => !empty($apelido) ? $apelido : $nome,
        'pontos' => 0,
        'partidas_jogadas' => 0,
        'vitorias' => 0,
        'derrotas' => 0,
        'games_vencidos' => 0,
        'games_perdidos' => 0
    ];
}

if ($erro) {
    $_SESSION['erro'] = 'Todos os nomes dos participantes são obrigatórios!';
    header('Location: cadastro.php');
    exit;
}

// Salvar participantes.json
$data_dir = __DIR__ . '/../data';
if (!is_dir($data_dir)) {
    mkdir($data_dir, 0755, true);
}

$arquivo = $data_dir . '/participantes.json';
if (!gravar_json($arquivo, $participantes)) {
    $_SESSION['erro'] = 'Erro ao salvar participantes!';
    header('Location: cadastro.php');
    exit;
}

// Redirecionar para escolha de formato
header('Location: ../configuracao/configuracao.php');
exit;