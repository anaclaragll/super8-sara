<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Participantes - Super 8</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👥 Cadastro de Participantes</h1>
            <p>Registre os 8 participantes do torneio</p>
        </div>

        <div class="breadcrumb">
            <a href="../index.php">← Voltar</a>
        </div>

        <div class="card">
            <h3>Etapa 1: Cadastrar 8 Participantes</h3>
            <p style="margin-bottom: 20px; color: #555;">Preencha os dados de cada jogador. O apelido é opcional.</p>

            <form method="POST" action="salvar_participantes.php" id="formParticipantes">
                <div id="participantes-container"></div>
                
                <div style="margin-top: 30px; text-align: center;">
                    <button type="submit" class="btn btn-success btn-large">
                        ✅ Salvar Participantes
                    </button>
                    <a href="../index.php" class="btn btn-danger" style="margin-left: 10px;">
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
        // Gerar campos para 8 participantes
        const container = document.getElementById('participantes-container');
        
        for (let i = 1; i <= 8; i++) {
            const html = `
                <div class="form-card">
                    <h3>Participante ${i}</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nome_${i}">Nome Completo *</label>
                            <input 
                                type="text" 
                                id="nome_${i}" 
                                name="nome_${i}" 
                                required
                                placeholder="Ex: João da Silva"
                            >
                        </div>
                        <div class="form-group">
                            <label for="apelido_${i}">Apelido (Opcional)</label>
                            <input 
                                type="text" 
                                id="apelido_${i}" 
                                name="apelido_${i}" 
                                placeholder="Ex: João"
                            >
                        </div>
                    </div>
                </div>
            `;
            container.innerHTML += html;
        }

        // Validação ao enviar
        document.getElementById('formParticipantes').addEventListener('submit', function(e) {
            let nomeVazio = false;
            for (let i = 1; i <= 8; i++) {
                if (!document.getElementById(`nome_${i}`).value.trim()) {
                    nomeVazio = true;
                    alert(`Por favor, preencha o nome do Participante ${i}`);
                    e.preventDefault();
                    break;
                }
            }
        });
    </script>
</body>
</html>