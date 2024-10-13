<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseSwotConsolidacao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_analise' => 'int',
        'id_ambiente_externo' => '?int',
        'id_ambiente_interno' => '?int',
        'avaliacao' => 'string',
    ];

    //--------------------------------------------------------------------

}
