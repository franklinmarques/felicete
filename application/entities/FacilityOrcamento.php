<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityOrcamento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'date',
        'tipo' => 'int',
        'id_subtipo' => '?int',
    ];

    //--------------------------------------------------------------------

}
