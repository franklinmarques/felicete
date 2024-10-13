<?php

include_once APPPATH . 'entities/Entity.php';

class EiEscolaSupervisor extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_escola' => 'int',
        'id_supervisor' => 'int',
        'id_usuario' => 'int',
        'turno' => '?string',
    ];

    //--------------------------------------------------------------------

}
