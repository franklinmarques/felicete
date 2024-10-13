<?php

include_once APPPATH . 'entities/Entity.php';

class EiValorFaturamento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_contrato' => 'int',
        'ano' => 'int',
        'semestre' => 'int',
        'id_cargo' => '?int',
        'id_funcao' => 'int',
        'qtde_horas' => '?time',
        'valor' => '?float',
        'valor_pagamento' => '?float',
        'valor2' => '?float',
        'valor_pagamento2' => '?float',
    ];

    //--------------------------------------------------------------------

}
