<?php

include_once APPPATH . 'entities/Entity.php';

class AvaliacaoexpDesempenho extends Entity
{
    protected $casts = [
        'id_avaliador' => 'int',
        'pontos_fortes' => '?string',
        'pontos_fracos' => '?string',
        'observacoes' => '?string',
        'data' => '?datetime',
    ];

    //--------------------------------------------------------------------

}
