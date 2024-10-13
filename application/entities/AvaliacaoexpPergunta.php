<?php

include_once APPPATH . 'entities/Entity.php';

class AvaliacaoexpPergunta extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_modelo' => 'int',
        'pergunta' => 'string',
        'tipo' => 'string',
    ];

    //--------------------------------------------------------------------

}
