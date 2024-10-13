<?php

include_once APPPATH . 'entities/Entity.php';

class AnalisePercepcaoGrupo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_analise' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
