<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_swot_consolidacao_model extends MY_Model
{
    protected $table = 'analise_swot_consolidacoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_analise' => 'required|is_natural_no_zero|max_length[11]',
        'id_ambiente_externo' => 'is_natural_no_zero|max_length[11]',
        'id_ambiente_interno' => 'is_natural_no_zero|max_length[11]',
        'avaliacao' => 'required|max_length[65535]',
    ];

    //--------------------------------------------------------------------

}
