<?php

include_once APPPATH . 'entities/Entity.php';

class StPosto extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'data' => 'date',
        'depto' => '?string',
        'area' => '?string',
        'setor' => '?string',
        'cargo' => '?string',
        'funcao' => '?string',
        'contrato' => '?string',
        'total_dias_mensais' => 'int',
        'total_horas_diarias' => 'int',
        'matricula' => '?string',
        'login' => '?string',
        'horario_entrada' => '?time',
        'horario_saida' => '?time',
        'valor_posto' => 'float',
        'valor_dia' => 'float',
        'valor_hora' => 'float',
    ];

    //--------------------------------------------------------------------

}
