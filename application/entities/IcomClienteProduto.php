<?php

include_once APPPATH . 'entities/Entity.php';

class IcomClienteProduto extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_cliente' => 'int',
        'id_produto' => 'int',
        'valor_faturamento' => 'float',
        'valor_pagamento' => 'float',
    ];

    //--------------------------------------------------------------------

}
