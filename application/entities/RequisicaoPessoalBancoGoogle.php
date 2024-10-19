<?php

include_once APPPATH . 'entities/Entity.php';

class RequisicaoPessoalBancoGoogle extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_requisicao' => 'int',
        'cliente' => 'int',
        'nome_candidato' => 'string',
        'cargo' => 'int',
        'cidade' => 'int',
        'deficiencia' => '?int',
        'telefone' => '?string',
        'fonte_contratacao' => '?int',
        'data_captacao' => '?date',
        'data_entrevista_rh' => '?date',
        'resultado_entrevista_rh' => '?int',
        'data_entrevista_cliente' => '?date',
        'resultado_entrevista_cliente' => '?int',
        'status' => '?int',
        'observacoes' => '?string',
    ];

    //--------------------------------------------------------------------

}
