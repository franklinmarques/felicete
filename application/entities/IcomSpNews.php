<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpNews extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'date',
        'mes' => 'string',
        'ano' => 'string',
        'descricao' => '?string',
        'arquivo' => 'string',
        'privado' => '?int',
    ];

    //--------------------------------------------------------------------

}
