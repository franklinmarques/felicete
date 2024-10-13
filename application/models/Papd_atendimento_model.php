<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Papd_atendimento_model extends MY_Model
{
    protected $table = 'papd_atendimentos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
        'id_paciente' => 'required|is_natural_no_zero|max_length[11]',
        'id_atividade' => 'required|is_natural_no_zero|max_length[11]',
        'data_atendimento' => 'required|valid_datetime',
    ];

    //--------------------------------------------------------------------

}
