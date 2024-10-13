<?php

include_once APPPATH . 'entities/Entity.php';

class EiFuncaoSupervisionada extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_supervisor' => 'int',
        'cargo' => 'int',
        'funcao' => 'int',
    ];

    //--------------------------------------------------------------------

}
