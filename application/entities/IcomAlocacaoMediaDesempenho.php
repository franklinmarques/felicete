<?php

include_once APPPATH . 'entities/Entity.php';

class IcomAlocacaoMediaDesempenho extends Entity
{
    protected $casts = [
        'id_alocacao' => 'int',
        'comprometimento' => '?float',
        'pontualidade' => '?float',
        'script' => '?float',
        'simpatia' => '?float',
        'empatia' => '?float',
        'postura' => '?float',
        'ferramenta' => '?float',
        'tradutorio' => '?float',
        'linguistico' => '?float',
        'neutralidade' => '?float',
        'discricao' => '?float',
        'fidelidade' => '?float',
        'tempo_medio' => '?time',
        'qtde_atendidas' => '?float',
        'qtde_recusadas' => '?float',
        'taxa_ocupacao' => '?float',
        'taxa_absenteismo' => '?float',
        'qtde_reclamacoes' => '?float',
        'extra_1' => '?float',
        'extra_2' => '?float',
        'extra_3' => '?float',
        'total_comportamento_performance' => '?float',
        'total_monitoria_qualidade' => '?float',
        'total_desempenho_quantitativo' => '?float',
        'total' => '?float',
    ];

    //--------------------------------------------------------------------

}
