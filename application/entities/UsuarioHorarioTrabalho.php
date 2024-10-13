<?php

include_once APPPATH . 'entities/Entity.php';

class UsuarioHorarioTrabalho extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'turno' => 'string',
        'domingo' => '?int',
        'segunda_feira' => '?int',
        'terca_feira' => '?int',
        'quarta_feira' => '?int',
        'quinta_feira' => '?int',
        'sexta_feira' => '?int',
        'sabado' => '?int',
        'horas_dia' => 'time',
        'minutos_descanso_dia' => '?time',
        'horario_entrada' => 'time',
        'horario_intervalo' => '?time',
        'horario_retorno' => '?time',
        'horario_saida' => 'time',
        'sem_intervalo' => '?int',
        'data_cadastro' => 'date',
        'data_edicao' => '?date',
    ];

    //--------------------------------------------------------------------

}
