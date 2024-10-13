<?php

include_once APPPATH . 'entities/Entity.php';

class CdCuidador extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_cuidador' => 'int',
        'id_escola' => 'int',
        'id_supervisor' => '?int',
        'turno' => 'string',
    ];

    //--------------------------------------------------------------------

}
