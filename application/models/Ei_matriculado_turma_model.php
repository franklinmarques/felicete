<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_matriculado_turma_model extends MY_Model
{
    protected $table = 'ei_matriculados_turmas';
    protected $primaryKey = 'id';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_matriculado' => 'required|is_natural_no_zero|max_length[11]',
        'id_alocado_horario' => 'required|is_natural_no_zero|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
