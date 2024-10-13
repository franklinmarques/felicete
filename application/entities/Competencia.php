<?php

include_once APPPATH . 'entities/Entity.php';

class Competencia extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'id_cargo' => 'int',
        'descricao' => 'string',
        'data_inicio' => 'datetime',
        'data_termino' => 'datetime',
        'status' => 'int',
    ];

    //--------------------------------------------------------------------

}
