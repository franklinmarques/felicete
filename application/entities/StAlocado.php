<?php

include_once APPPATH . 'entities/Entity.php';

class StAlocado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_usuario' => 'int',
        'nome' => 'string',
        'cargo' => '?string',
        'funcao' => '?string',
        'id_posto' => '?int',
        'tipo_horario' => 'string',
        'nivel' => 'string',
        'tipo_bck' => '?string',
        'data_recesso' => '?date',
        'data_retorno' => '?date',
        'id_usuario_bck' => '?int',
        'nome_bck' => '?string',
        'data_desligamento' => '?date',
        'id_usuario_sub' => '?int',
        'nome_sub' => '?string',
        'dias_acrescidos' => '?float',
        'horas_acrescidas' => '?float',
        'total_acrescido' => '?float',
        'total_faltas' => '?time',
        'total_atrasos' => '?time',
        'horas_saldo' => '?time',
        'horas_saldo_acumulado' => '?time',
    ];

    //--------------------------------------------------------------------

}
