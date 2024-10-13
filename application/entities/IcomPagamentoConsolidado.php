<?php

include_once APPPATH . 'entities/Entity.php';

class IcomPagamentoConsolidado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_aprovacao' => 'int',
        'id_usuario_prestador' => 'int',
        'total_horas' => '?float',
        'valor_total' => '?float',
        'data_validacao' => '?date',
        'assinatura_validador' => '?string',
    ];

    //--------------------------------------------------------------------

}
