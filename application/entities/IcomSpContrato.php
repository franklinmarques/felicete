<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpContrato extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'date',
        'nome_responsavel' => 'string',
        'nome_empresa' => 'string',
        'telefone' => '?string',
        'email' => 'string',
        'motivo_ligacao' => '?string',
        'agente_comercial' => '?string',
        'possui_interesse' => '?int',
    ];

    //--------------------------------------------------------------------

}
