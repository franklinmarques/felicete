<?php

include_once APPPATH . 'entities/Entity.php';

class CompetenciaModelo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
        'tipo' => 'string',
    ];

    //--------------------------------------------------------------------

}
