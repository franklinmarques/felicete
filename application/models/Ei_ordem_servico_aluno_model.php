<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_ordem_servico_aluno_model extends MY_Model
{
    protected $table = 'ei_ordens_servico_alunos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_os_escola' => 'required|is_natural_no_zero|max_length[11]',
        'id_aluno' => 'required|is_natural_no_zero|max_length[11]',
        'id_aluno_curso' => 'required|is_natural_no_zero|max_length[11]',
        'data_inicio' => 'valid_date',
        'data_termino' => 'valid_date',
        'modulo' => 'max_length[20]',
        'nota' => 'decimal|max_length[4]',
    ];

    //--------------------------------------------------------------------

}
