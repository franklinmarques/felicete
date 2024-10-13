<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseCfeFatorChaveSucesso extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_analise' => 'int',
        'fator_chave' => 'string',
        'peso' => '?int',
        'impacto' => '?int',
        'resultado' => '?int',
    ];

    //--------------------------------------------------------------------

}
