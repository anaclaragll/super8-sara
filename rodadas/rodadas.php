<?php
require_once __DIR__ . '/../utils/json_helper.php';
require_once __DIR__ . '/../utils/torneio.php';

$participantes = ler_json(__DIR__ . '/../data/participantes.json');
$rodadas = ler_json(__DIR__ . '/../data/rodadas.json');
$metadados = ler_json(__DIR__ . '/../data/metadados.json');
$duplas = ler_json(__DIR__ . '/../data/duplas.json');

if (!$participantes || !$rodadas || !$metadados) {
    header('Location: ../index.php');
    exit;
}

$formato = $metadados['formato'] ?? 'rotativas';
$rodada_atual = $metadados['rodada_atual'] ?? 1;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lançar Placares - Super 8</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 Lançar Placares</h1>
            <p>Rodada <?php echo $rodada_atual; ?> de 7</p>
        </div>

        <div class="breadcrumb">
            <a href="../index.php">← Menu Principal</a>
        </div>

        <?php
        // Mostrar barra de progresso das rodadas
        ?>
        <div style="margin-bottom: 30px;">
            <div style="background: var(--light); padding: 15px; border-radius: 8px;">
                <strong>Progresso do Torneio:</strong>
                <div style="margin-top: 10px; display: flex; gap: 5px;">
                    <?php for ($i = 1; $i <= 7; $i++): ?>
                        <div style="
                            flex: 1;
                            height: 30px;
                            border-radius: 5px;
                            background: <?php echo $i < $rodada_atual ? 'var(--success)' : ($i == $rodada_atual ? 'var(--primary)' : 'var(--border)'); ?>;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            color: white;
                            font-weight: bold;
                        ">
                            R<?php echo $i; ?>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>

        <?php if ($rodada_atual <= 7): ?>
            <?php
            $rodada = $rodadas[$rodada_atual - 1];
            $todas_completas = true;
            ?>

            <div class="rodada-section">
                <h2 class="rodada-title">Rodada <?php echo $rodada['numero']; ?></h2>

                <form method="POST" action="salvar_placar.php" id="formPlacares">
                    <?php foreach ($rodada['partidas'] as $idx_partida => $partida): ?>
                        <div class="partida-box">
                            <div class="partida-title">
                                🎾 Quadra <?php echo $partida['quadra']; ?>
                            </div>

                            <?php
                            $nome_dupla_a = obter_nomes_dupla($partida['dupla_a'], $participantes);
                            $nome_dupla_b = obter_nomes_dupla($partida['dupla_b'], $participantes);
                            $placar_a_val = $partida['placar_a'] ?? '';
                            $placar_b_val = $partida['placar_b'] ?? '';
                            ?>

                            <div class="placar-input">
                                <div>
                                    <strong><?php echo htmlspecialchars($nome_dupla_a); ?></strong>
                                </div>
                                <input 
                                    type="number" 
                                    name="placar_a_<?php echo $idx_partida; ?>" 
                                    class="score-display" 
                                    min="0" 
                                    max="10"
                                    value="<?php echo $placar_a_val; ?>"
                                    required
                                    placeholder="0"
                                >
                                <div class="placar-vs">×</div>
                                <input 
                                    type="number" 
                                    name="placar_b_<?php echo $idx_partida; ?>" 
                                    class="score-display" 
                                    min="0" 
                                    max="10"
                                    value="<?php echo $placar_b_val; ?>"
                                    required
                                    placeholder="0"
                                >
                                <div>
                                    <strong><?php echo htmlspecialchars($nome_dupla_b); ?></strong>
                                </div>
                            </div>

                            <input type="hidden" name="quadra_<?php echo $idx_partida; ?>" value="<?php echo $partida['quadra']; ?>">
                            <input type="hidden" name="num_partidas" value="<?php echo count($rodada['partidas']); ?>">
                        </div>
                    <?php endforeach; ?>

                    <div style="margin-top: 30px; text-align: center;">
                        <button type="submit" class="btn btn-success btn-large">
                            ✅ Salvar Placares e Avançar
                        </button>
                        <a href="../index.php" class="btn btn-danger" style="margin-left: 10px;">
                            ❌ Voltar
                        </a>
                    </div>
                </form>
            </div>

        <?php else: ?>
            <div class="card" style="background: var(--success); color: white; text-align: center;">
                <h2>🏆 Torneio Finalizado!</h2>
                <p style="margin: 20px 0;">Todas as 7 rodadas foram completadas.</p>
                <a href="../classificacao/classificacao.php" class="btn btn-primary">
                    Ver Classificação Final
                </a>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>Super 8 Beach Tennis © 2026</p>
    </footer>

    <script>
        // Validação de placares
        document.getElementById('formPlacares')?.addEventListener('submit', function(e) {
            const numPartidas = parseInt(document.querySelector('input[name="num_partidas"]')?.value || 0);
            
            for (let i = 0; i < numPartidas; i++) {
                const placarA = document.querySelector(`input[name="placar_a_${i}"]`);
                const placarB = document.querySelector(`input[name="placar_b_${i}"]`);
                
                if (!placarA || !placarB) continue;
                
                const a = parseInt(placarA.value);
                const b = parseInt(placarB.value);
                
                if (isNaN(a) || isNaN(b)) {
                    alert('Todos os placares devem ser números!');
                    e.preventDefault();
                    return;
                }
                
                if (a < 0 || b < 0 || a > 10 || b > 10) {
                    alert('Placares devem estar entre 0 e 10!');
                    e.preventDefault();
                    return;
                }
            }
        });
    </script>
</body>
</html>