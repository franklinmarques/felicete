<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpScriptTipo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_cliente' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
