<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_ordem_servico_turma_model extends MY_Model
{
    protected $table = 'ei_ordens_servico_turmas';
    protected $primaryKey = 'id';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_os_aluno' => 'required|is_natural_no_zero|max_length[11]',
        'id_os_horario' => 'required|is_natural_no_zero|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
