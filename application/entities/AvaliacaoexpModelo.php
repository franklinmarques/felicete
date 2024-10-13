<?php

include_once APPPATH . 'entities/Entity.php';

class AvaliacaoexpModelo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'tipo' => 'string',
        'observacao' => '?string',
        'id_copia' => '?int',
    ];

    //--------------------------------------------------------------------

}
