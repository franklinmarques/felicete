<?php

include_once APPPATH . 'entities/Entity.php';

class StAlocacao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'date',
        'depto' => 'string',
        'area' => 'string',
        'setor' => 'string',
        'ano' => 'int',
        'mes' => 'int',
        'dia_fechamento' => '?int',
        'contrato' => '?string',
        'descricao_servico' => '?string',
        'valor_servico' => '?float',
        'qtde_alocados_potenciais' => '?int',
        'qtde_alocados_ativos' => '?int',
        'turnover_reposicao' => '?int',
        'turnover_aumento_quadro' => '?int',
        'turnover_desligamento_empresa' => '?int',
        'turnover_desligamento_colaborador' => '?int',
        'observacoes' => '?string',
        'valor_projetado' => '?float',
        'valor_realizado' => '?float',
        'total_faltas' => 'float',
        'total_dias_cobertos' => 'float',
        'total_dias_descobertos' => 'float',
        'mes_bloqueado' => '?int',
    ];

    //--------------------------------------------------------------------

}
