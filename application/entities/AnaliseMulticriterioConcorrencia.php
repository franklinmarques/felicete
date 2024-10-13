<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseMulticriterioConcorrencia extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_criterio' => 'int',
        'id_concorrente' => 'int',
        'desempenho' => 'int',
        'resultado' => 'float',
    ];

    //--------------------------------------------------------------------

}
