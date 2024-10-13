<?php

include_once APPPATH . 'entities/Entity.php';

class TipoDocumento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'datacadastro' => 'datetime',
        'descricao' => 'string',
        'categoria' => '?int',
        'usuario' => 'int'
    ];

    //--------------------------------------------------------------------

}
