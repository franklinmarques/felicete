<?php

include_once APPPATH . 'entities/Entity.php';

class AnalisePercepcao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'data' => 'date',
        'tipo' => 'string',
        'descricao' => '?string',
    ];

    //--------------------------------------------------------------------

}
