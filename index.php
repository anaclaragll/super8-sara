<?php
session_start();

// Verificar se há um torneio em andamento
$participantes_file = __DIR__ . '/data/participantes.json';
$rodadas_file = __DIR__ . '/data/rodadas.json';

$torneio_existe = file_exists($participantes_file) && file_exists($rodadas_file);

if (!is_dir(__DIR__ . '/data')) {
    mkdir(__DIR__ . '/data', 0755, true);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super 8 Beach Tennis - Sistema de Classificação</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏖️ Super 8 Beach Tennis</h1>
            <p>Sistema de Classificação e Pontuação</p>
        </div>

        <div class="menu-principal">
            <?php if ($torneio_existe): ?>
                <div class="alert-info">
                    <strong>Torneio em andamento</strong>
                    <p>Escolha uma opção para continuar:</p>
                </div>
                
                <div class="button-group">
                    <a href="participantes/visualizar.php" class="btn btn-primary">
                        👥 Ver Participantes
                    </a>
                    <a href="rodadas/rodadas.php" class="btn btn-primary">
                        📋 Lançar Placares
                    </a>
                    <a href="classificacao/classificacao.php" class="btn btn-success">
                        🏆 Tabela de Classificação
                    </a>
                    <a href="utils/reiniciar.php" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja reiniciar o torneio? Todos os dados serão perdidos!')">
                        🔄 Reiniciar Torneio
                    </a>
                </div>
            <?php else: ?>
                <div class="welcome-box">
                    <h2>Bem-vindo ao Super 8!</h2>
                    <p>Este sistema gerencia torneios de beach tennis no formato "todos contra todos".</p>
                    <p><strong>Para começar, cadastre os 8 participantes do torneio.</strong></p>
                </div>

                <div class="button-group">
                    <a href="participantes/cadastro.php" class="btn btn-primary btn-large">
                        ➕ Cadastrar Participantes
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>Super 8 Beach Tennis © 2026 | Desenvolvido para Programação para Internet I</p>
    </footer>
</body>
</html>