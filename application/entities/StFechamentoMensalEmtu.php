<?php

include_once APPPATH . 'entities/Entity.php';

class StFechamentoMensalEmtu extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'mes' => 'int',
        'ano' => 'int',
        'unidade' => 'string',
        'qtde_dados' => '?int',
        'qtde_digitadores' => '?int',
        'qtde_dias_uteis' => '?int',
        'valor_receita' => '?float',
        'valor_custo_fixo' => '?float',
        'valor_custo_variavel' => '?float',
        'valor_custo_total' => '?float',
        'valor_resultado' => '?float',
        'resultado_percentual' => '?float',
    ];

    //--------------------------------------------------------------------

}
