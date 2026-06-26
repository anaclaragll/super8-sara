<?php
require_once __DIR__ . '/../utils/json_helper.php';

$participantes = ler_json(__DIR__ . '/../data/participantes.json');

if (!$participantes) {
    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participantes - Super 8</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👥 Participantes</h1>
            <p>Jogadores cadastrados no torneio</p>
        </div>

        <div class="breadcrumb">
            <a href="../index.php">← Voltar</a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome Completo</th>
                        <th>Apelido</th>
                        <th>Partidas</th>
                        <th>Vitórias</th>
                        <th>Derrotas</th>
                        <th>Pontos</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($participantes as $p): ?>
                    <tr>
                        <td><strong><?php echo $p['id']; ?></strong></td>
                        <td><?php echo htmlspecialchars($p['nome']); ?></td>
                        <td><?php echo htmlspecialchars($p['apelido']); ?></td>
                        <td><?php echo $p['partidas_jogadas']; ?></td>
                        <td><?php echo $p['vitorias']; ?></td>
                        <td><?php echo $p['derrotas']; ?></td>
                        <td><strong><?php echo $p['pontos']; ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="../index.php" class="btn btn-primary">
                ← Voltar ao Menu
            </a>
        </div>
    </div>

    <footer>
        <p>Super 8 Beach Tennis © 2026</p>
    </footer>
</body>
</html>