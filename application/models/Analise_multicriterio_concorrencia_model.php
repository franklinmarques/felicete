<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_multicriterio_concorrencia_model extends MY_Model
{
    protected $table = 'analise_multicriterios_concorrencias';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_criterio' => 'required|is_natural_no_zero|max_length[11]',
        'id_concorrente' => 'required|is_natural_no_zero|max_length[11]',
        'desempenho' => 'required|integer|less_than_equal_to[10]',
        'resultado' => 'required|numeric|less_than_equal_to[100]',
    ];

    //--------------------------------------------------------------------

}
