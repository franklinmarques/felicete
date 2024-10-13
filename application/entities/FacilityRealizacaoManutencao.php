<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityRealizacaoManutencao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_realizacao' => 'int',
        'id_modelo_manutencao' => 'int',
        'numero_os' => 'string',
        'possui_problema' => 'int',
        'vistoriado' => 'int',
        'nao_aplicavel' => 'int',
        'descricao_problema' => '?string',
        'observacoes' => '?string',
        'data_abertura' => 'date',
        'data_realizacao' => '?date',
        'realizacao_cat' => '?string',
        'status' => '?string',
    ];

    //--------------------------------------------------------------------

}
