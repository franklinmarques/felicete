<?php

include_once APPPATH . 'entities/Entity.php';

class EiInsumo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'tipo' => 'string',
    ];

    //--------------------------------------------------------------------

}
