<?php

include_once APPPATH . 'entities/Entity.php';

class EiAlocado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_alocacao_escola' => 'int',
        'id_os_profissional' => '?int',
        'id_cuidador' => '?int',
        'cuidador' => '?string',
        'valor_hora' => '?float',
        'valor_hora_operacional' => '?float',
        'valor_hora_pagamento' => '?float',
        'horas_diarias' => '?float',
        'horas_semanais' => '?float',
        'qtde_dias' => '?float',
        'horas_semestre' => '?float',
        'total_dias_letivos' => 'int',
        'data_inicio_contrato' => '?date',
        'data_termino_contrato' => '?date',
        'horas_mensais_custo' => '?time',
        'valor_total' => '?float',
    ];

    //--------------------------------------------------------------------

}
