<?php

include_once APPPATH . 'entities/Entity.php';

class PdiDesenvolvimento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_pdi' => 'int',
        'competencia' => 'string',
        'descricao' => 'string',
        'expectativa' => 'string',
        'resultado' => 'string',
        'data_inicio' => 'datetime',
        'data_termino' => 'datetime',
        'status' => '?string',
    ];

    //--------------------------------------------------------------------

}
