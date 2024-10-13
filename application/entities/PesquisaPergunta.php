<?php

include_once APPPATH . 'entities/Entity.php';

class PesquisaPergunta extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_modelo' => 'int',
        'id_categoria' => '?int',
        'pergunta' => 'string',
        'tipo_resposta' => 'string',
        'tipo_eneagrama' => '?int',
        'prefixo_resposta' => '?string',
        'justificativa' => '?int',
        'valor_min' => '?int',
        'valor_max' => '?int',
    ];

    //--------------------------------------------------------------------

}
