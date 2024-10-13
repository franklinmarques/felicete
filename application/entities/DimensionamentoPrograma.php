<?php

include_once APPPATH . 'entities/Entity.php';

class DimensionamentoPrograma extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_job' => 'int',
        'id_executor' => 'int',
        'volume_trabalho' => '?float',
        'qtde_horas_disponiveis' => '?float',
        'tipo_valor' => '?string',
        'tipo_mao_obra' => '?string',
        'unidades' => '?string',
        'mao_obra' => '?string',
        'carga_horaria_necessaria' => '?float',
        'horario_inicio_projetado' => '?time',
        'horario_termino_projetado' => '?time',
        'horario_inicio_real' => '?time',
        'horario_termino_real' => '?time',
        'status' => 'string',
    ];

    //--------------------------------------------------------------------

}
