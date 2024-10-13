<?php

include_once APPPATH . 'entities/Entity.php';

class EiCoordenadorAprovacao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_aprovador' => 'int',
        'ano_referencia' => 'int',
        'semestre_referencia' => 'int',
        'mes_referencia' => 'int',
        'cliente_aprovacao' => '?string',
        'cargo_aprovacao' => '?string',
        'funcao_aprovacao' => '?string',
        'data_liberacao' => 'date',
        'arquivo_assinatura_aprovacao' => '?string',
    ];

    //--------------------------------------------------------------------

}
