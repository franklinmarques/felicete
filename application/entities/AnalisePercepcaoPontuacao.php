<?php

include_once APPPATH . 'entities/Entity.php';

class AnalisePercepcaoPontuacao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_atributo' => 'int',
        'id_concorrente' => '?int',
        'id_grupo' => '?int',
        'pontuacao' => 'int',
    ];

    //--------------------------------------------------------------------

}
