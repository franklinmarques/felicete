<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseGrupo extends Entity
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
