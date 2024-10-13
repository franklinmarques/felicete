<?php

include_once APPPATH . 'entities/Entity.php';

class Evento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'date_from' => 'datetime',
        'date_to' => 'datetime',
        'type' => 'int',
        'title' => 'string',
        'description' => 'string',
        'link' => '?string',
        'color' => '?string',
        'status' => 'int',
        'id_usuario' => '?int',
        'id_usuario_referenciado' => '?int',
    ];

    //--------------------------------------------------------------------

}
