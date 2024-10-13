<?php

include_once APPPATH . 'entities/Entity.php';

class RequisicaoPessoalResultado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_teste' => 'int',
        'id_pergunta' => 'int',
        'peso_max' => '?int',
        'id_alternativa' => '?int',
        'valor' => '?int',
        'resposta' => '?string',
        'nota' => '?int',
        'data_avaliacao' => '?datetime',
    ];

    //--------------------------------------------------------------------

}
