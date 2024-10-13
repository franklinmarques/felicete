<?php

include_once APPPATH . 'entities/Entity.php';

class AnalisePercepcaoGrupoConcorrente extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_grupo' => 'int',
        'id_concorrente' => 'int',
    ];

    //--------------------------------------------------------------------

}
