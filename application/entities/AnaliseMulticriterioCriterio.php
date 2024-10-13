<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseMulticriterioCriterio extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_dimensao' => 'int',
        'nome' => 'string',
        'descricao' => '?string',
        'peso' => '?int',
    ];

    //--------------------------------------------------------------------

}
