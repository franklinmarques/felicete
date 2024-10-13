<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityModelo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_facility_empresa' => 'int',
        'nome' => 'string',
        'tipo' => '?string',
        'versao' => 'string',
        'status' => 'int',
        'id_copia' => '?int',
    ];

    //--------------------------------------------------------------------

}
