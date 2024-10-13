<?php

include_once APPPATH . 'entities/Entity.php';

class Pesquisa extends Entity
{
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
        'id_modelo' => 'int',
        'data_inicio' => 'datetime',
        'data_termino' => 'datetime',
    ];

    //--------------------------------------------------------------------

}
