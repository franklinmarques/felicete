<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpSiteBusca extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'link_acesso' => 'string',
        'observacoes' => '?string',
    ];

    //--------------------------------------------------------------------

}
