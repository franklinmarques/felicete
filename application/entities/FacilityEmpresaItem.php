<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityEmpresaItem extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_facility_empresa' => '?int',
        'nome' => 'string',
        'ativo' => 'int',
    ];

    //--------------------------------------------------------------------

}
