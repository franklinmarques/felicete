<?php

include_once APPPATH . 'entities/Entity.php';

class PesquisaLifoComportamento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_estilo' => 'int',
        'situacao_comportamental' => 'string',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
