<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_swot_estrategia_model extends MY_Model
{
    protected $table = 'analise_swot_estrategias';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_consolidacao' => 'required|is_natural_no_zero|max_length[11]',
        'estrategia' => 'required|max_length[65535]',
    ];

    //--------------------------------------------------------------------

}
