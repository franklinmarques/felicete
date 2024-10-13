<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseSwotAmbienteInterno extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_analise' => 'int',
        'status' => 'int',
        'ponto_fraco_forte' => 'string',
    ];

    //--------------------------------------------------------------------

}
