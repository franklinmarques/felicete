<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_swot_ambiente_externo_model extends MY_Model
{
    protected $table = 'analise_swot_ambiente_externo';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_analise' => 'required|is_natural_no_zero|max_length[11]',
        'status' => 'required|integer|exact_length[1]',
        'risco_oportunidade' => 'required|max_length[65535]',
    ];

    public const STATUS = [
        '0' => 'Risco',
        '1' => 'Oportunidade',
    ];

    //--------------------------------------------------------------------

}
