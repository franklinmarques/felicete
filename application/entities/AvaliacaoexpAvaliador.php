<?php

include_once APPPATH . 'entities/Entity.php';

class AvaliacaoexpAvaliador extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_avaliado' => 'int',
        'id_avaliador' => 'int',
        'data_avaliacao' => 'date',
        'id_evento' => '?int',
    ];

    //--------------------------------------------------------------------

}
