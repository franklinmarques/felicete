<?php

include_once APPPATH . 'entities/Entity.php';

class RecrutamentoCargo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_recrutamento' => 'int',
        'cargo' => 'string',
    ];

    //--------------------------------------------------------------------

}
