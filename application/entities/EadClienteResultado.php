<?php

include_once APPPATH . 'entities/Entity.php';

class EadClienteResultado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_acesso' => 'int',
        'id_questao' => 'int',
        'id_alternativa' => '?int',
        'valor' => '?int',
        'resposta' => '?string',
        'nota' => '?int',
        'data_avaliacao' => 'datetime',
        'status' => 'int',
    ];

    //--------------------------------------------------------------------

}
