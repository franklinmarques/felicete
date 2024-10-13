<?php

include_once APPPATH . 'entities/Entity.php';

class Recrutamento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'data_inicio' => 'datetime',
        'data_termino' => 'datetime',
        'requisitante' => 'string',
        'tipo_vaga' => '?string',
        'status' => '?string',
    ];

    //--------------------------------------------------------------------

}
