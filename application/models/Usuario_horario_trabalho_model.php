<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Usuario_horario_trabalho_model extends MY_Model
{
    protected $table = 'usuarios_horarios_trabalho';

    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
        'turno' => 'required|max_length[255]',
        'domingo' => 'integer|exact_length[1]',
        'segunda_feira' => 'integer|exact_length[1]',
        'terca_feira' => 'integer|exact_length[1]',
        'quarta_feira' => 'integer|exact_length[1]',
        'quinta_feira' => 'integer|exact_length[1]',
        'sexta_feira' => 'integer|exact_length[1]',
        'sabado' => 'integer|exact_length[1]',
        'horas_dia' => 'required|valid_time',
        'minutos_descanso_dia' => 'valid_time',
        'horario_entrada' => 'required|valid_time',
        'horario_intervalo' => 'valid_time',
        'horario_retorno' => 'valid_time',
        'horario_saida' => 'required|valid_time',
        'sem_intervalo' => 'integer|exact_length[1]',
        'data_cadastro' => 'required|valid_date',
        'data_edicao' => 'valid_date',
    ];

    //--------------------------------------------------------------------

}
