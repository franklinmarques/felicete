<?php

include_once APPPATH . 'entities/Entity.php';

class Avaliacaoexp extends Entity
{
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
        'id_modelo' => 'int',
        'data_inicio' => 'date',
        'data_termino' => 'date',
        'ativo' => 'int',
    ];

    //--------------------------------------------------------------------

}
