<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_medicao_mensal_model extends MY_Model
{
    protected $table = 'ei_medicoes_mensais';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'ano' => 'required|is_natural_no_zero|max_length[4]',
        'semestre' => 'required|is_natural_no_zero|less_than_equal_to[2]',
        'mes' => 'required|is_natural_no_zero|less_than_equal_to[12]',
        'depto' => 'max_length[255]',
        'id_diretoria' => 'is_natural_no_zero|max_length[11]',
        'total_escolas' => 'required|integer|max_length[11]',
        'total_aluno' => 'required|integer|max_length[11]',
        'total_cuidadores' => 'required|integer|max_length[11]',
        'observacoes' => 'max_length[65535]',
    ];

    //--------------------------------------------------------------------

}
