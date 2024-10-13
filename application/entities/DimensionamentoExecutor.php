<?php

include_once APPPATH . 'entities/Entity.php';

class DimensionamentoExecutor extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_crono_analise' => 'int',
        'tipo' => 'string',
        'id_equipe' => '?int',
        'id_usuario' => '?int',
        'status_apontamento_ativo' => '?int',
        'tipo_apuracao' => '?string',
        'nivel_apuracao' => '?int',
        'id_processo_apuracao' => '?int',
        'id_atividade_apuracao' => '?int',
        'id_etapa_apuracao' => '?int',
        'data_inicio_apuracao' => '?date',
        'data_termino_apuracao' => '?date',
    ];

    //--------------------------------------------------------------------

}
