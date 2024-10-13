<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseMulticriterioConcorrente extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_analise' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
