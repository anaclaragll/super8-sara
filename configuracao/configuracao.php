<?php
session_start();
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
    <title>Configuração - Super 8</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚙️ Configuração do Torneio</h1>
            <p>Escolha o formato de jogo</p>
        </div>

        <div class="breadcrumb">
            <a href="../index.php">← Voltar</a>
        </div>

        <div class="card">
            <h3>Escolha o Formato de Duplas</h3>
            <p style="margin-bottom: 30px;">Selecione como as duplas serão formadas durante o torneio:</p>

            <form method="POST" action="processar_formato.php">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                    
                    <!-- Opção A: Duplas Rotativas -->
                    <div class="form-card" style="border: 3px solid transparent; cursor: pointer;" onclick="document.getElementById('rotativas').checked = true; this.style.borderColor = 'var(--primary)'">
                        <div style="text-align: center;">
                            <h4 style="font-size: 1.5em; margin-bottom: 15px;">🔁</h4>
                            <input type="radio" id="rotativas" name="formato" value="rotativas" required>
                            <label for="rotativas" style="display: inline; font-weight: bold; margin-left: 10px;">Duplas Rotativas</label>
                        </div>
                        <p style="margin-top: 15px; font-size: 0.95em; line-height: 1.5;">
                            As duplas são sorteadas a cada rodada. Cada jogador atua com parceiros diferentes ao longo do torneio. A pontuação é individual.
                        </p>
                    </div>

                    <!-- Opção B: Duplas Fixas -->
                    <div class="form-card" style="border: 3px solid transparent; cursor: pointer;" onclick="document.getElementById('fixas').checked = true; this.style.borderColor = 'var(--primary)'">
                        <div style="text-align: center;">
                            <h4 style="font-size: 1.5em; margin-bottom: 15px;">👥</h4>
                            <input type="radio" id="fixas" name="formato" value="fixas" required>
                            <label for="fixas" style="display: inline; font-weight: bold; margin-left: 10px;">Duplas Fixas</label>
                        </div>
                        <p style="margin-top: 15px; font-size: 0.95em; line-height: 1.5;">
                            Você escolhe 4 duplas que jogam juntas durante todo o torneio. A pontuação é acumulada individualmente.
                        </p>
                    </div>

                </div>

                <div style="text-align: center;">
                    <button type="submit" class="btn btn-success btn-large">
                        ▶️ Próximo: Gerar Rodadas
                    </button>
                    <a href="../index.php" class="btn btn-danger" style="margin-left: 10px;">
                        ❌ Cancelar
                    </a>
                </div>
            </form>
        </div>

        <div class="card" style="margin-top: 30px; background: #F0F8FF;">
            <h4>ℹ️ Informações</h4>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li><strong>Duplas Rotativas:</strong> Use quando quiser máxima variação de parceiros</li>
                <li><strong>Duplas Fixas:</strong> Use quando há duplas pré-definidas ou parceiros frequentes</li>
            </ul>
        </div>
    </div>

    <footer>
        <p>Super 8 Beach Tennis © 2026</p>
    </footer>

    <script>
        // Melhorar UX dos cards
        document.querySelectorAll('.form-card').forEach(card => {
            const radio = card.querySelector('input[type="radio"]');
            card.addEventListener('click', function() {
                radio.checked = true;
                document.querySelectorAll('.form-card').forEach(c => {
                    c.style.borderColor = 'transparent';
                });
                this.style.borderColor = 'var(--primary)';
            });
            
            if (radio.checked) {
                card.style.borderColor = 'var(--primary)';
            }
        });
    </script>
</body>
</html>