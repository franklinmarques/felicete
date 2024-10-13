<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Atividade_scheduler_mes_model extends MY_Model
{
    protected $table = 'atividades_scheduler_meses';
    protected $primaryKey = 'id_atividade_scheduler';
    protected $useAutoIncrement = false;
    protected $validationRules = [
        'id_atividade_scheduler' => 'required|is_natural_no_zero|max_length[11]',
        'janeiro' => 'numeric|less_than_equal_to[1]',
        'fevereiro' => 'numeric|less_than_equal_to[1]',
        'marco' => 'is_natural|less_than_equal_to[1]',
        'abril' => 'is_natural|less_than_equal_to[1]',
        'maio' => 'is_natural|less_than_equal_to[1]',
        'junho' => 'is_natural|less_than_equal_to[1]',
        'julho' => 'is_natural|less_than_equal_to[1]',
        'agosto' => 'is_natural|less_than_equal_to[1]',
        'setembro' => 'is_natural|less_than_equal_to[1]',
        'outubro' => 'is_natural|less_than_equal_to[1]',
        'novembro' => 'is_natural|less_than_equal_to[1]',
        'dezembro' => 'is_natural|less_than_equal_to[1]',
    ];

    //--------------------------------------------------------------------

}
