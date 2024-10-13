<?php

include_once APPPATH . 'entities/Entity.php';

class RecrutamentoTeste extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_candidato' => 'int',
        'id_modelo' => 'int',
        'data_inicio' => 'datetime',
        'data_termino' => 'datetime',
        'minutos_duracao' => '?int',
        'aleatorizacao' => '?string',
        'data_acesso' => '?datetime',
        'data_envio' => '?datetime',
        'status' => '?string',
    ];

    //--------------------------------------------------------------------

}
