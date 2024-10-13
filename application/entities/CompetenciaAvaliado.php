<?php

include_once APPPATH . 'entities/Entity.php';

class CompetenciaAvaliado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_competencia' => 'int',
        'id_usuario' => 'int',
    ];

    //--------------------------------------------------------------------

}
