<?php

include_once APPPATH . 'entities/Entity.php';

class IcomFaturamentoConsolidado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_aprovacao' => 'int',
        'id_cliente' => 'int',
        'total_horas' => '?float',
        'valor_total' => '?float',
        'data_validacao' => '?date',
        'data_nova_validacao' => '?date',
        'data_aprovacao' => '?date',
        'data_faturado' => '?date',
        'assinatura_validador' => '?string',
    ];

    //--------------------------------------------------------------------

}
