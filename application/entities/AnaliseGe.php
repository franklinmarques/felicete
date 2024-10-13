<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseGe extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'data' => 'date',
        'descricao' => '?string',
    ];

    //--------------------------------------------------------------------

}
