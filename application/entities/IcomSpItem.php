<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpItem extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'date',
        'tipo' => 'string',
        'versao' => '?string',
        'mes' => 'string',
        'ano' => 'string',
        'descricao' => '?string',
        'arquivo' => 'string',
        'privado' => '?int',
    ];

    //--------------------------------------------------------------------

}
