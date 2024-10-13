<?php

include_once APPPATH . 'entities/Entity.php';

class CdSupervisor extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_supervisor' => 'int',
        'id_escola' => 'int',
        'turno' => 'string',
    ];

    //--------------------------------------------------------------------

}
