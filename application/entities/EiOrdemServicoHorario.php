<?php

include_once APPPATH . 'entities/Entity.php';

class EiOrdemServicoHorario extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_os_profissional' => 'int',
        'id_funcao' => '?int',
        'id_os_profissional_sub1' => '?int',
        'id_funcao_sub1' => '?int',
        'data_substituicao1' => '?date',
        'id_os_profissional_sub2' => '?int',
        'id_funcao_sub2' => '?int',
        'data_substituicao2' => '?date',
        'dia_semana' => '?int',
        'periodo' => '?int',
        'horario_inicio' => '?time',
        'horario_termino' => '?time',
        'total_dias_mes1' => '?int',
        'total_dias_mes2' => '?int',
        'total_dias_mes3' => '?int',
        'total_dias_mes4' => '?int',
        'total_dias_mes5' => '?int',
        'total_dias_mes6' => '?int',
        'valor_hora' => '?float',
        'horas_diarias' => '?float',
        'qtde_dias' => '?float',
        'horas_semanais' => '?float',
        'qtde_semanas' => '?int',
        'horas_mensais' => '?float',
        'horas_semestre' => '?float',
        'valor_hora_mensal' => '?float',
        'valor_hora_operacional' => '?float',
        'horas_mensais_custo' => '?time',
        'data_inicio_contrato' => '?date',
        'data_termino_contrato' => '?date',
        'desconto_mensal_1' => '?float',
        'desconto_mensal_2' => '?float',
        'desconto_mensal_3' => '?float',
        'desconto_mensal_4' => '?float',
        'desconto_mensal_5' => '?float',
        'desconto_mensal_6' => '?float',
        'valor_mensal_1' => '?float',
        'valor_mensal_2' => '?float',
        'valor_mensal_3' => '?float',
        'valor_mensal_4' => '?float',
        'valor_mensal_5' => '?float',
        'valor_mensal_6' => '?float',
    ];

    //--------------------------------------------------------------------

}
