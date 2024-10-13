<?php

include_once APPPATH . 'entities/Entity.php';

class AnalisePercepcaoAtributo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_analise' => 'int',
        'nome' => 'string',
        'descricao' => '?string',
        'descritivo_superior' => '?string',
        'descritivo_inferior' => '?string',
        'media_pontuacao' => '?float',
    ];

    //--------------------------------------------------------------------

}
