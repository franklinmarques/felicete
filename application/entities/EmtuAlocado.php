<?php

include_once APPPATH . 'entities/Entity.php';

class EmtuAlocado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_usuario' => '?int',
        'nome_usuario' => 'string',
        'id_funcao' => '?int',
    ];

    //--------------------------------------------------------------------

}
