<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSessaoPagamento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_profissional' => 'int',
        'id_cliente' => 'int',
        'id_produto' => 'int',
        'ano' => 'int',
        'mes' => 'int',
        'valor_total' => 'float',
        'valor_pagamento' => '?float',
        'valor_residuo' => '?float',
        'data_pagamento' => '?date',
        'status' => '?string',
        'observacoes' => '?string',
    ];

    //--------------------------------------------------------------------

}
