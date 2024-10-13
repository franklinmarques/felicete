<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseSwotAmbienteExterno extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_analise' => 'int',
        'status' => 'int',
        'risco_oportunidde' => 'string',
    ];

    //--------------------------------------------------------------------

}
