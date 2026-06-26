<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: configuracao.php');
    exit;
}

$formato = isset($_POST['formato']) ? $_POST['formato'] : '';

if (!in_array($formato, ['rotativas', 'fixas'])) {
    $_SESSION['erro'] = 'Formato inválido!';
    header('Location: configuracao.php');
    exit;
}

// Salvar formato escolhido em sessão
$_SESSION['formato'] = $formato;

// Redirecionar conforme formato
if ($formato === 'fixas') {
    header('Location: duplas_fixas.php');
} else {
    header('Location: gerar_rodadas.php');
}
exit;