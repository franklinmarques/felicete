<?php

include_once APPPATH . 'entities/Entity.php';

class IcomFaturamentoAprovacao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'mes_referencia' => 'int',
        'ano_referencia' => 'int',
        'id_usuario_aprovador' => 'int',
        'data_aprovacao' => 'datetime',
    ];

    //--------------------------------------------------------------------

}
