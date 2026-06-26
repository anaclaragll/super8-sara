<?php
require_once __DIR__ . '/../utils/json_helper.php';
require_once __DIR__ . '/../utils/torneio.php';

$participantes = ler_json(__DIR__ . '/../data/participantes.json');
$rodadas = ler_json(__DIR__ . '/../data/rodadas.json');
$metadados = ler_json(__DIR__ . '/../data/metadados.json');

if (!$participantes || !$rodadas) {
    header('Location: ../index.php');
    exit;
}

// Recalcular pontuação
$participantes = calcular_pontuacao($participantes, $rodadas);
$participantes_ordenados = ordenar_classificacao($participantes);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classificação - Super 8</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏆 Classificação Final</h1>
            <p>Ranking dos Participantes</p>
        </div>

        <div class="breadcrumb">
            <a href="../index.php">← Menu Principal</a>
            <a href="../rodadas/rodadas.php">| Lançar Placares</a>
        </div>

        <?php
        // Mostrar pódio se houver pelo menos 3 participantes
        if (count($participantes_ordenados) >= 3):
        ?>
        <div class="podio">
            <!-- 2º lugar -->
            <div class="podio-place segundo">
                <h3>🥈</h3>
                <div class="nome"><?php echo htmlspecialchars($participantes_ordenados[1]['apelido']); ?></div>
                <div class="pontos"><?php echo $participantes_ordenados[1]['pontos']; ?> pontos</div>
            </div>

            <!-- 1º lugar -->
            <div class="podio-place primeiro">
                <h3>🥇</h3>
                <div class="nome"><?php echo htmlspecialchars($participantes_ordenados[0]['apelido']); ?></div>
                <div class="pontos"><?php echo $participantes_ordenados[0]['pontos']; ?> pontos</div>
            </div>

            <!-- 3º lugar -->
            <div class="podio-place terceiro">
                <h3>🥉</h3>
                <div class="nome"><?php echo htmlspecialchars($participantes_ordenados[2]['apelido']); ?></div>
                <div class="pontos"><?php echo $participantes_ordenados[2]['pontos']; ?> pontos</div>
            </div>
        </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">Pos.</th>
                        <th>Jogador</th>
                        <th>Partidas</th>
                        <th>Vitórias</th>
                        <th>Derrotas</th>
                        <th>Games V./P.</th>
                        <th style="text-align: right;">Pontos</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($participantes_ordenados as $posicao => $p): ?>
                    <tr>
                        <td>
                            <span class="rank">
                                <?php
                                if ($posicao === 0) echo '🥇 1º';
                                elseif ($posicao === 1) echo '🥈 2º';
                                elseif ($posicao === 2) echo '🥉 3º';
                                else echo ($posicao + 1) . 'º';
                                ?>
                            </span>
                        </td>
                        <td><strong><?php echo htmlspecialchars($p['apelido']); ?></strong></td>
                        <td><?php echo $p['partidas_jogadas']; ?></td>
                        <td><?php echo $p['vitorias']; ?></td>
                        <td><?php echo $p['derrotas']; ?></td>
                        <td><?php echo $p['games_vencidos']; ?> / <?php echo $p['games_perdidos']; ?></td>
                        <td style="text-align: right; font-weight: bold; color: var(--primary);"><?php echo $p['pontos']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card" style="margin-top: 30px; background: #F0F8FF;">
            <h4>📊 Regras de Pontuação</h4>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li><strong>Vitória na partida:</strong> +2 pontos</li>
                <li><strong>Games vencidos:</strong> +1 ponto por game</li>
                <li><strong>Derrota:</strong> 0 pontos (mas ganha pontos por games)</li>
            </ul>
            <p style="margin-top: 15px; font-size: 0.9em; color: #666;">
                <strong>Critério de desempate:</strong> 1º) Pontos totais; 2º) Saldo de games; 3º) Games vencidos; 4º) ID do jogador
            </p>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <button onclick="window.print();" class="btn btn-primary" style="margin-right: 10px;">
                🖨️ Imprimir Classificação
            </button>
            <a href="../index.php" class="btn btn-success">
                ← Voltar ao Menu
            </a>
        </div>
    </div>

    <footer>
        <p>Super 8 Beach Tennis © 2026</p>
    </footer>

    <style>
        @media print {
            body {
                background: white;
            }
            .container {
                box-shadow: none;
            }
            .breadcrumb, footer, button {
                display: none;
            }
            .btn {
                display: none;
            }
        }
    </style>
</body>
</html>