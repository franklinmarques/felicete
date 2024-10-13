<?php

include_once APPPATH . 'entities/Entity.php';

class StContrato extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_usuario' => '?int',
        'nome' => 'string',
        'depto' => 'string',
        'area' => 'string',
        'contrato' => 'string',
        'data_assinatura' => '?date',
    ];

    //--------------------------------------------------------------------

}
