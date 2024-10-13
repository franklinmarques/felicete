<?php

include_once APPPATH . 'entities/Entity.php';

class DimensionamentoCronoAnalise extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'id_processo' => '?int',
        'data_inicio' => 'date',
        'data_termino' => 'date',
        'status' => '?string',
        'base_tempo' => '?string',
        'unidade_producao' => '?string',
        'data_inicio_apuracao' => '?string',
        'data_termino_apuracao' => '?string',
        'tipo_apuracao' => '?string',
        'nivel_apuracao' => '?int',
        'id_processo_apuracao' => '?int',
        'id_atividade_apuracao' => '?int',
        'id_etapa_apuracao' => '?int',
        'status_apontamento' => '?int',
    ];

    //--------------------------------------------------------------------

}
