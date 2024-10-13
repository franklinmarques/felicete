<?php

include_once APPPATH . 'entities/Entity.php';

class CompetenciaAvaliador extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_avaliado' => 'int',
    ];

    //--------------------------------------------------------------------

}
