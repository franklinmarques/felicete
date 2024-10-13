<?php

include_once APPPATH . 'entities/Entity.php';

class CompetenciaResultado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_avaliador' => 'int',
        'cargo_dimensao' => 'int',
        'nivel' => '?int',
        'atitude' => '?int',
    ];

    //--------------------------------------------------------------------

}
