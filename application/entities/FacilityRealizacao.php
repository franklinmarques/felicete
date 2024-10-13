<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityRealizacao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_modelo' => 'int',
        'mes' => 'int',
        'ano' => 'int',
        'pendencias' => 'int',
        'id_usuario_vistoriador' => '?int',
        'tipo_executor' => '?string',
        'status' => 'string',
    ];

    //--------------------------------------------------------------------

}
