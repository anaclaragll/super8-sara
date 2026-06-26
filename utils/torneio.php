<?php
require_once __DIR__ . '/json_helper.php';

/**
 * Gera 7 rodadas com duplas ROTATIVAS
 * Usa algoritmo Round Robin adaptado para 8 jogadores
 */
function gerar_rodadas_rotativas($participantes) {
    $rodadas = [];
    $num_rodadas = 7;
    
    // Criar lista de IDs dos participantes
    $ids = array_column($participantes, 'id');
    
    for ($rodada = 1; $rodada <= $num_rodadas; $rodada++) {
        // Embaralhar para criar variedade
        $ids_embaralhados = $ids;
        shuffle($ids_embaralhados);
        
        // Criar 2 partidas (4 jogadores por partida em 2 duplas)
        $partidas = [];
        
        // Partida 1: Jogadores 1-2 vs 3-4
        $partidas[] = [
            'quadra' => 1,
            'dupla_a' => ['id' => $ids_embaralhados[0], 'id2' => $ids_embaralhados[1]],
            'dupla_b' => ['id' => $ids_embaralhados[2], 'id2' => $ids_embaralhados[3]],
            'placar_a' => null,
            'placar_b' => null,
            'completa' => false
        ];
        
        // Partida 2: Jogadores 5-6 vs 7-8
        $partidas[] = [
            'quadra' => 2,
            'dupla_a' => ['id' => $ids_embaralhados[4], 'id2' => $ids_embaralhados[5]],
            'dupla_b' => ['id' => $ids_embaralhados[6], 'id2' => $ids_embaralhados[7]],
            'placar_a' => null,
            'placar_b' => null,
            'completa' => false
        ];
        
        $rodadas[] = [
            'numero' => $rodada,
            'partidas' => $partidas,
            'completa' => false
        ];
    }
    
    return $rodadas;
}

/**
 * Gera rodadas para duplas FIXAS
 * Todos contra todos com 4 duplas
 */
function gerar_rodadas_duplas_fixas($duplas) {
    $rodadas = [];
    
    // Algoritmo Round Robin para 4 duplas
    // 4 duplas = 6 combinações possíveis
    // Vamos gerar 7 rodadas com repetições aleatórias
    
    // Combinações possíveis
    $combinacoes = [];
    for ($i = 0; $i < 3; $i++) {
        for ($j = $i + 1; $j < 4; $j++) {
            $combinacoes[] = [$i, $j];
        }
    }
    
    // Embaralhar para variar
    $todas_combinacoes = [];
    for ($k = 0; $k < 2; $k++) {
        foreach ($combinacoes as $combo) {
            $todas_combinacoes[] = $combo;
        }
    }
    shuffle($todas_combinacoes);
    
    // Pegar 7 rodadas
    for ($rodada = 1; $rodada <= 7; $rodada++) {
        $combo = $todas_combinacoes[$rodada - 1];
        $dupla_a_idx = $combo[0];
        $dupla_b_idx = $combo[1];
        
        $rodadas[] = [
            'numero' => $rodada,
            'partidas' => [
                [
                    'quadra' => 1,
                    'dupla_a' => $duplas[$dupla_a_idx],
                    'dupla_b' => $duplas[$dupla_b_idx],
                    'placar_a' => null,
                    'placar_b' => null,
                    'completa' => false
                ]
            ],
            'completa' => false
        ];
    }
    
    return $rodadas;
}

/**
 * Calcula pontuação com base nos placares
 */
function calcular_pontuacao($participantes, $rodadas) {
    // Resetar pontuação
    foreach ($participantes as &$p) {
        $p['pontos'] = 0;
        $p['partidas_jogadas'] = 0;
        $p['vitorias'] = 0;
        $p['derrotas'] = 0;
        $p['games_vencidos'] = 0;
        $p['games_perdidos'] = 0;
    }
    
    // Processar cada rodada
    foreach ($rodadas as $rodada) {
        foreach ($rodada['partidas'] as $partida) {
            if ($partida['placar_a'] === null || $partida['placar_b'] === null) {
                continue;
            }
            
            $placar_a = (int)$partida['placar_a'];
            $placar_b = (int)$partida['placar_b'];
            
            // Jogadores da dupla A
            $jogadores_a = [];
            if (isset($partida['dupla_a']['id'])) {
                $jogadores_a[] = $partida['dupla_a']['id'];
            }
            if (isset($partida['dupla_a']['id2'])) {
                $jogadores_a[] = $partida['dupla_a']['id2'];
            }
            
            // Jogadores da dupla B
            $jogadores_b = [];
            if (isset($partida['dupla_b']['id'])) {
                $jogadores_b[] = $partida['dupla_b']['id'];
            }
            if (isset($partida['dupla_b']['id2'])) {
                $jogadores_b[] = $partida['dupla_b']['id2'];
            }
            
            // Atualizar estatísticas
            foreach ($jogadores_a as $jog_id) {
                $idx = array_search($jog_id, array_column($participantes, 'id'));
                if ($idx !== false) {
                    $participantes[$idx]['partidas_jogadas']++;
                    $participantes[$idx]['games_vencidos'] += $placar_a;
                    $participantes[$idx]['games_perdidos'] += $placar_b;
                    
                    if ($placar_a > $placar_b) {
                        $participantes[$idx]['vitorias']++;
                        $participantes[$idx]['pontos'] += 2;
                    } else {
                        $participantes[$idx]['derrotas']++;
                    }
                    
                    // Adicionar pontos por games
                    $participantes[$idx]['pontos'] += $placar_a;
                }
            }
            
            foreach ($jogadores_b as $jog_id) {
                $idx = array_search($jog_id, array_column($participantes, 'id'));
                if ($idx !== false) {
                    $participantes[$idx]['partidas_jogadas']++;
                    $participantes[$idx]['games_vencidos'] += $placar_b;
                    $participantes[$idx]['games_perdidos'] += $placar_a;
                    
                    if ($placar_b > $placar_a) {
                        $participantes[$idx]['vitorias']++;
                        $participantes[$idx]['pontos'] += 2;
                    } else {
                        $participantes[$idx]['derrotas']++;
                    }
                    
                    // Adicionar pontos por games
                    $participantes[$idx]['pontos'] += $placar_b;
                }
            }
        }
    }
    
    return $participantes;
}

/**
 * Ordena participantes por pontuação (com desempate por saldo de games)
 */
function ordenar_classificacao($participantes) {
    usort($participantes, function($a, $b) {
        // Primeiro: comparar pontos
        if ($a['pontos'] != $b['pontos']) {
            return $b['pontos'] - $a['pontos'];
        }
        
        // Desempate 1: Saldo de games
        $saldo_a = $a['games_vencidos'] - $a['games_perdidos'];
        $saldo_b = $b['games_vencidos'] - $b['games_perdidos'];
        if ($saldo_a != $saldo_b) {
            return $saldo_b - $saldo_a;
        }
        
        // Desempate 2: Games vencidos
        if ($a['games_vencidos'] != $b['games_vencidos']) {
            return $b['games_vencidos'] - $a['games_vencidos'];
        }
        
        // Desempate 3: Ordem de ID
        return $a['id'] - $b['id'];
    });
    
    return $participantes;
}

/**
 * Obtém nomes dos participantes de uma dupla
 */
function obter_nomes_dupla($dupla, $participantes) {
    $nomes = [];
    
    if (isset($dupla['id'])) {
        $p = array_filter($participantes, fn($x) => $x['id'] == $dupla['id']);
        if ($p) {
            $p = reset($p);
            $nomes[] = $p['apelido'] ?? $p['nome'];
        }
    }
    
    if (isset($dupla['id2'])) {
        $p = array_filter($participantes, fn($x) => $x['id'] == $dupla['id2']);
        if ($p) {
            $p = reset($p);
            $nomes[] = $p['apelido'] ?? $p['nome'];
        }
    }
    
    return implode(' & ', $nomes);
}