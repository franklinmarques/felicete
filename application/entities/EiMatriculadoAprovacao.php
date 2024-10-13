<?php

include_once APPPATH . 'entities/Entity.php';

class EiMatriculadoAprovacao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_matriculado' => 'int',
        'id_alocado' => 'int',
        'cargo' => '?string',
        'funcao' => '?string',
        'data_referencia' => '?date',
        'data_hora_aprovacao_escola' => '?datetime',
        'nome_aprovador_escola' => '?string',
        'status_aprovacao_escola' => '?int',
        'observacoes_escola' => '?string',
        'data_hora_aprovacao_cps' => '?datetime',
        'nome_aprovador_cps' => '?string',
        'status_aprovacao_cps' => '?int',
        'observacoes_cps' => '?string',
    ];

    //--------------------------------------------------------------------

}
