<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseMulticriterioDimensao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_analise' => 'int',
        'nome' => 'string',
        'descricao' => '?string',
    ];

    //--------------------------------------------------------------------

}
