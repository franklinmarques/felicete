<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpOperadora extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome_operadora' => 'string',
        'link_acesso' => '?string',
    ];

    //--------------------------------------------------------------------

}
