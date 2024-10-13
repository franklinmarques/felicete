<?php

include_once APPPATH . 'entities/Entity.php';

class RecrutamentoCandidato extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_cargo' => 'int',
        'id_usuario' => 'int',
    ];

    //--------------------------------------------------------------------

}
