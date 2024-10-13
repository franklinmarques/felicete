<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityEmpresaRevisao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_item' => 'int',
        'nome' => 'string',
        'tipo' => 'string',
    ];

    //--------------------------------------------------------------------

}
