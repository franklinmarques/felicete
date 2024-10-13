<?php

include_once APPPATH . 'entities/Entity.php';

class RecrutamentoPergunta extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_modelo' => 'int',
        'pergunta' => 'string',
        'tipo_resposta' => 'string',
        'tipo_eneagrama' => '?int',
        'id_competencia' => '?int',
        'competencia' => '?string',
        'justificativa' => '?int',
        'valor_min' => '?int',
        'valor_max' => '?int',
    ];

    //--------------------------------------------------------------------

}
