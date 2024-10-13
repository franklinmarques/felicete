<?php

include_once APPPATH . 'entities/Entity.php';

class PesquisaJungCaracteristica extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'tipo_comportamental' => 'string',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
