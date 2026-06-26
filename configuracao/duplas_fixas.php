<?php
session_start();
require_once __DIR__ . '/../utils/json_helper.php';

$participantes = ler_json(__DIR__ . '/../data/participantes.json');

if (!$participantes || $_SESSION['formato'] !== 'fixas') {
    header('Location: configuracao.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Definir Duplas Fixas - Super 8</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👥 Definir Duplas Fixas</h1>
            <p>Forme as 4 duplas que jogarão juntas</p>
        </div>

        <div class="breadcrumb">
            <a href="configuracao.php">← Voltar</a>
        </div>

        <div class="card">
            <p style="margin-bottom: 20px; color: #555;">Escolha 2 participantes para cada dupla. Cada jogador deve estar em apenas 1 dupla.</p>

            <form method="POST" action="salvar_duplas_fixas.php" id="formDuplas">
                <div id="duplas-container"></div>
                
                <div style="margin-top: 30px; text-align: center;">
                    <button type="submit" class="btn btn-success btn-large">
                        ✅ Gerar Rodadas com Duplas Fixas
                    </button>
                    <a href="configuracao.php" class="btn btn-danger" style="margin-left: 10px;">
                        ❌ Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <p>Super 8 Beach Tennis © 2026</p>
    </footer>

    <script>
        const participantes = <?php echo json_encode($participantes); ?>;
        const container = document.getElementById('duplas-container');
        
        // Gerar dropdowns para 4 duplas
        for (let d = 1; d <= 4; d++) {
            const html = `
                <div class="form-card">
                    <h3>Dupla ${d}</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="jogador1_dupla${d}">Jogador 1 *</label>
                            <select id="jogador1_dupla${d}" name="jogador1_dupla${d}" required>
                                <option value="">-- Selecione --</option>
                                ${participantes.map(p => `<option value="${p.id}">${p.nome}</option>`).join('')}
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="jogador2_dupla${d}">Jogador 2 *</label>
                            <select id="jogador2_dupla${d}" name="jogador2_dupla${d}" required>
                                <option value="">-- Selecione --</option>
                                ${participantes.map(p => `<option value="${p.id}">${p.nome}</option>`).join('')}
                            </select>
                        </div>
                    </div>
                </div>
            `;
            container.innerHTML += html;
        }

        // Validação ao enviar
        document.getElementById('formDuplas').addEventListener('submit', function(e) {
            const selecionados = new Set();
            
            for (let d = 1; d <= 4; d++) {
                const j1 = document.getElementById(`jogador1_dupla${d}`).value;
                const j2 = document.getElementById(`jogador2_dupla${d}`).value;
                
                if (!j1 || !j2) {
                    alert(`Por favor, preencha a Dupla ${d}`);
                    e.preventDefault();
                    return;
                }
                
                if (j1 === j2) {
                    alert(`Dupla ${d}: Escolha 2 jogadores diferentes!`);
                    e.preventDefault();
                    return;
                }
                
                if (selecionados.has(j1) || selecionados.has(j2)) {
                    alert('Um jogador não pode estar em 2 duplas diferentes!');
                    e.preventDefault();
                    return;
                }
                
                selecionados.add(j1);
                selecionados.add(j2);
            }
            
            if (selecionados.size !== 8) {
                alert('Todos os 8 jogadores devem estar em alguma dupla!');
                e.preventDefault();
            }
        });
    </script>
</body>
</html>