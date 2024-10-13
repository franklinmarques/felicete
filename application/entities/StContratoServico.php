<?php

include_once APPPATH . 'entities/Entity.php';

class StContratoServico extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_contrato' => 'int',
        'tipo' => 'int',
        'descricao' => 'string',
        'data_reajuste' => '?date',
        'valor' => 'float',
    ];

    //--------------------------------------------------------------------

}
