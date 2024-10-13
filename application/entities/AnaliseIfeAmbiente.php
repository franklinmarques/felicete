<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseIfeAmbiente extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_analise' => 'int',
        'status' => 'int',
        'ponto_fraco_forte' => 'string',
        'peso' => '?int',
        'impacto' => '?int',
        'resultado' => '?int',
    ];

    //--------------------------------------------------------------------

}
