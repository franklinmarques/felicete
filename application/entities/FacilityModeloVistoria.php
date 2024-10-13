<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityModeloVistoria extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_modelo' => 'int',
        'id_vistoria' => 'int',
        'status' => '?int',
    ];

    //--------------------------------------------------------------------

}
