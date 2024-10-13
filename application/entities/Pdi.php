<?php

include_once APPPATH . 'entities/Entity.php';

class Pdi extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'nome' => 'string',
        'descricao' => '?string',
        'data_inicio' => '?datetime',
        'data_termino' => '?datetime',
        'observacao' => '?string',
        'status' => '?string',
    ];

    //--------------------------------------------------------------------

}
