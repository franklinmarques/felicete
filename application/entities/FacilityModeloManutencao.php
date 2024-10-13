<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityModeloManutencao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_modelo' => 'int',
        'id_manutencao' => 'int',
        'status' => '?int',
    ];

    //--------------------------------------------------------------------

}
